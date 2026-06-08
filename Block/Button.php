<?php
declare(strict_types=1);

/**
 * @category    Bugnatics
 * @package     Bugnatics_GoToTopButton
 * @copyright   Copyright (c) 2026 Bugnatics
 * @author      tech@bugnatics.com
 */

namespace Bugnatics\GoToTopButton\Block;

use Bugnatics\GoToTopButton\Helper\Data;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Filesystem\DirectoryList;
use Magento\Framework\View\Asset\Repository;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use Magento\Store\Model\StoreManagerInterface;

class Button extends Template
{
    /**
     * @var Data
     */
    protected Data $helper;

    /**
     * @var DirectoryList
     */
    protected DirectoryList $directoryList;

    /**
     * @var StoreManagerInterface
     */
    protected $_storeManager;

    /**
     * @var Repository
     */
    protected Repository $_assetRepository;

    /**
     * @param Context $context
     * @param Data $helper
     * @param DirectoryList $directoryList
     * @param array $data
     */
    public function __construct(Context $context, Data $helper, DirectoryList $directoryList, array $data = [])
    {
        $this->helper = $helper;
        $this->directoryList = $directoryList;
        $this->_storeManager = $context->getStoreManager();
        $this->_assetRepository = $context->getAssetRepository();
        parent::__construct($context, $data);
    }

    /**
     * @return bool
     * @throws NoSuchEntityException
     */
    public function isActive(): bool
    {
        return ($this->getConfig('general/active') == "1");
    }

    /**
     * @param $key
     * @return mixed
     * @throws NoSuchEntityException
     */
    public function getConfig($key)
    {
        return $this->helper->getConfigValue($key, $this->_storeManager->getStore()->getId());
    }

    /**
     * @return false|string
     * @throws NoSuchEntityException
     */
    public function getConfigJson(): false|string
    {
        $array = ['scrollTop' => $this->getConfig('general/offset')];
        return json_encode($array);
    }

    /**
     * @return string
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function getImageUrl(): string
    {
        $relPath = $this->helper->getImageUrl();
        if ($relPath) {
            $fullPath = $this->directoryList->getPath('media') . '/' . ltrim($relPath, '/');
            if (is_file($fullPath)) {
                $mediaUrl = $this->_storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);
                return rtrim($mediaUrl, '/') . '/' . ltrim($relPath, '/');
            }
        }
        return $this->_assetRepository->createAsset('Bugnatics_GoToTopButton::images/default.png', ['area' => 'frontend'])->getUrl();
    }
}
