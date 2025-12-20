<?php
// Note: session_start() should be called in the main page file before including db.php

// Kontrollera om användarnamn och lösenord finns i sessionen
if (!isset($_SESSION['personnummer'])) {
    die("<script>setTimeout(function(){ location.href='loginForm.php' });</script>");
}

// JSON-baserad databashantering (ersätter MySQL)
class JsonDB {
    private $dataDir;
    
    public function __construct($dataDir = __DIR__ . '/data') {
        $this->dataDir = $dataDir;
    }
    
    private function readJson($filename) {
        $filepath = $this->dataDir . '/' . $filename;
        if (!file_exists($filepath)) {
            return [];
        }
        $content = file_get_contents($filepath);
        return json_decode($content, true) ?? [];
    }
    
    private function writeJson($filename, $data) {
        $filepath = $this->dataDir . '/' . $filename;
        file_put_contents($filepath, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
    
    public function query($table, $conditions = []) {
        $data = $this->readJson($table . '.json');
        
        if (empty($conditions)) {
            return $data;
        }
        
        return array_filter($data, function($item) use ($conditions) {
            foreach ($conditions as $key => $value) {
                if (!isset($item[$key]) || $item[$key] != $value) {
                    return false;
                }
            }
            return true;
        });
    }
    
    public function insert($table, $data) {
        $existing = $this->readJson($table . '.json');
        
        // Auto-increment ID if not provided
        if (!isset($data['id'])) {
            $maxId = 0;
            foreach ($existing as $item) {
                if (isset($item['id']) && $item['id'] > $maxId) {
                    $maxId = $item['id'];
                }
            }
            $data['id'] = $maxId + 1;
        }
        
        $existing[] = $data;
        $this->writeJson($table . '.json', $existing);
        return $data['id'];
    }
    
    public function update($table, $conditions, $newData) {
        $data = $this->readJson($table . '.json');
        
        foreach ($data as $index => $item) {
            $match = true;
            foreach ($conditions as $key => $value) {
                if (!isset($item[$key]) || $item[$key] != $value) {
                    $match = false;
                    break;
                }
            }
            if ($match) {
                $data[$index] = array_merge($item, $newData);
            }
        }
        
        $this->writeJson($table . '.json', $data);
    }
    
    public function delete($table, $conditions) {
        $data = $this->readJson($table . '.json');
        
        $data = array_filter($data, function($item) use ($conditions) {
            foreach ($conditions as $key => $value) {
                if (isset($item[$key]) && $item[$key] == $value) {
                    return false;
                }
            }
            return true;
        });
        
        $this->writeJson($table . '.json', array_values($data));
    }
}

// Skapa en global databas-instans
$db = new JsonDB();

// Hämta användarinformation från sessionen
$firstName = $_SESSION['firstName'];
$lastName = $_SESSION['lastName'];

$originalPnr = $_SESSION['personnummer'];
$echoPnr = substr_replace($originalPnr, '-', 8, 0);

$company = 'Mölndals Vårdcentral (G5)';
?>