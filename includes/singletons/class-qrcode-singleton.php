<?php

namespace KaiPfeiffer\PatientFile;

if (!defined('ABSPATH')) {
    exit;
}

use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Label\Label;
use Endroid\QrCode\Logo\Logo;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\ValidationException;

/**
 * @class QrCode_Singleton
 * 
 * @since   0.1.0
 */
class QrCode_Singleton
{

    use Singleton_Trait;


    /**
     * 
     * 
     * @var PngWriter
     */
    protected $writer;

    protected $defaults;

    /**
     * Konstruktor
     */
    protected function __construct()
    {
        $this->writer = new PngWriter();
        $this->defaults = array(
            'encoding' => new Encoding('UTF-8'),
            'errorCorrectionLevel' => ErrorCorrectionLevel::Low,
            'size' => 300,
            'margin' => 10,
            'roundBlockSizeMode' => RoundBlockSizeMode::Margin,
            'foregroundColor' => new Color(0, 0, 0),
            'backgroundColor' => new Color(255, 255, 255)
        );
    }

    public function get_string($data)
    {
        $qr_code = new QrCode($data);
        $result = $this->writer->write($qr_code);
        return $result->getString();
    }

    public function write($data, $file_path)
    {
        $qr_code = new QrCode($data);
        $result = $this->writer->write($qr_code);
        $result->saveToFile($file_path);
        return is_file($file_path);
    }
}
