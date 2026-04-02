<?php
/**
 * ci3_to_ci4_cleanup.php
 * Automated Find-and-Replace for CodeIgniter 3 to 4 migration.
 * Run via: php ci3_to_ci4_cleanup.php
 */

$targetDir = __DIR__ . '/app';

$replacements = [
    // Database Result Methods
    '->num_rows()'   => '->getNumRows()',
    '->result()'     => '->getResult()',
    '->result_array()' => '->getResultArray()',
    '->row()'        => '->getRow()',
    '->first_row()'  => '->getFirstRow()',
    '->last_row()'   => '->getLastRow()',
    
    // Session replacements
    '$this->session->userdata(' => 'session()->get(',
    '$this->session->set_userdata(' => 'session()->set(',
    '$this->session->flashdata(' => 'session()->getFlashdata(',
    '$this->session->set_flashdata(' => 'session()->setFlashdata(',
];

function processDirectory($dir, $replacements) {
    $it = new RecursiveDirectoryIterator($dir);
    foreach (new RecursiveIteratorIterator($it) as $file) {
        if ($file->getExtension() === 'php') {
            $filePath = $file->getRealPath();
            $content = file_get_contents($filePath);
            $originalContent = $content;
            
            foreach ($replacements as $search => $replace) {
                $content = str_replace($search, $replace, $content);
            }
            
            // Special handling for $this->db in views
            if (strpos($filePath, 'Views') !== false) {
                if (strpos($content, '$this->db') !== false) {
                    // Replace $this->db-> with $db->
                    $content = str_replace('$this->db->', '$db->', $content);
                    // Prepend DB connection if not present
                    if (strpos($content, '$db = \Config\Database::connect();') === false) {
                        // We try to inject it near the first PHP tag
                        $content = preg_replace('/<\?php/', "<?php\n\$db = \\Config\\Database::connect();", $content, 1);
                    }
                }
            }

            if ($content !== $originalContent) {
                file_put_contents($filePath, $content);
                echo "Processed: $filePath\n";
            }
        }
    }
}

echo "Starting cleanup in $targetDir...\n";
processDirectory($targetDir, $replacements);
echo "Cleanup completed!\n";
