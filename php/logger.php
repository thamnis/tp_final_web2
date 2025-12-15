<?php
/**
 * Classe pour gérer les logs
 */
class Logger
{
    private $logFile;

    /**
     * Constructeur
     * @param string $file Le chemin vers le fichier de log
     */
    public function __construct($file = '/logs/app.log')
    {
        $this->logFile = $file;

        // Créer le répertoire de logs s'il n'existe pas
        $dir = dirname($file);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
    }

    /**
     * Enregistre un message dans le log
     * @param string $level Le niveau de log (INFO, WARNING, ERROR)
     * @param string $message Le message à loguer
     */
    public function log($level, $message)
    {
        $timestamp = date('Y-m-d H:i:s');
        $logMessage = "[$timestamp] [$level] $message" . PHP_EOL;

        // Écrire dans le fichier
        file_put_contents($this->logFile, $logMessage, FILE_APPEND);
    }

    /**
     * Méthodes de raccourci pour les niveaux de log courants
     */
    public function info($message)
    {
        $this->log('INFO', $message);
    }

    public function warning($message)
    {
        $this->log('WARNING', $message);
    }

    public function error($message)
    {
        $this->log('ERROR', $message);
    }
}
?>
