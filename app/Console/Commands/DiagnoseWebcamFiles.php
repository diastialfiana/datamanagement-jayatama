<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\DocumentFile;
use Illuminate\Support\Facades\Storage;

class DiagnoseWebcamFiles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'diagnose:webcam-files {--fix : Attempt to fix missing files by creating dummies}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Diagnose and report status of webcam uploaded files';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting webcam file diagnosis...');

        // 1. Find all files that look like webcam uploads
        $webcamFiles = DocumentFile::where('original_name', 'LIKE', '%webcam%')
            ->orWhere('original_name', 'LIKE', '%camera%')
            ->get();

        $this->info("Found {$webcamFiles->count()} potential webcam files in database.");

        $missing = 0;
        $exists = 0;
        $fixed = 0;

        $bar = $this->output->createProgressBar($webcamFiles->count());
        $bar->start();

        foreach ($webcamFiles as $file) {
            $path = $file->file_path;
            
            // Check if file exists in public disk
            if (Storage::disk('public')->exists($path)) {
                $exists++;
            } else {
                $missing++;
                $this->newLine();
                $this->error("MISSING: [ID: {$file->id}] {$file->original_name}");
                $this->line("   Path: {$path}");
                
                // Attempt fix if requested
                if ($this->option('fix')) {
                    try {
                        $this->line("   Attempting fix...");
                        $dummyContent = "Recovered/Dummy content for: " . $file->original_name;
                        
                        // Ensure directory exists
                        $dir = dirname($path);
                        if (!Storage::disk('public')->exists($dir)) {
                            Storage::disk('public')->makeDirectory($dir, 0755, true);
                        }

                        Storage::disk('public')->put($path, $dummyContent);
                        if (Storage::disk('public')->exists($path)) {
                            $fixed++;
                            $this->info("   FIXED: Created dummy file.");
                        } else {
                            $this->warn("   FAILED to create file.");
                        }
                    } catch (\Exception $e) {
                        $this->error("   Error fixing: " . $e->getMessage());
                    }
                }
            }
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $this->table(
            ['Metric', 'Count'],
            [
                ['Total Webcam Files', $webcamFiles->count()],
                ['Files Existing', $exists],
                ['Files Missing', $missing],
                ['Files Fixed', $fixed],
            ]
        );

        return 0;
    }
}
