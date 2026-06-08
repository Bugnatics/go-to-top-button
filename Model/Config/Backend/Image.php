<?php
declare(strict_types=1);

/**
 * @category    Bugnatics
 * @package     Bugnatics_GoToTopButton
 * @copyright   Copyright (c) 2026 Bugnatics
 * @author      tech@bugnatics.com
 */

namespace Bugnatics\GoToTopButton\Model\Config\Backend;

use Magento\Framework\App\ObjectManager;

class Image extends \Magento\Config\Model\Config\Backend\Image
{
    /**
     * @param $uploadDir
     * @return string
     */
    protected function getUploadDirPath($uploadDir): string
    {
        $directoryList = ObjectManager::getInstance()->get('\Magento\Framework\Filesystem\DirectoryList');
        return rtrim($directoryList->getPath('media'), '/') . '/' . ltrim($uploadDir, '/');
    }
}
