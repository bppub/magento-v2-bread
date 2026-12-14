<?php

namespace Bread\BreadCheckout\Helper;

use Magento\Backend\App\Area\FrontNameResolver;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\App\State;

class AdminOrder extends AbstractHelper
{
    protected $_session;

    /**
     * @var State
     */
    protected $appState;

    public function __construct(
        Context $context,
        \Magento\Backend\Model\Session\Quote $session,
        State $appState
    ) {
        $this->_session = $session;
        $this->appState = $appState;
        parent::__construct($context);
    }

    public function isAdminOrder()
    {
        // Outside adminhtml, getQuote() can create an orphan admin quote that
        // breaks logged-in REST checkout ("Invalid state change requested").
        try {
            if ($this->appState->getAreaCode() !== FrontNameResolver::AREA_CODE) {
                return false;
            }
        } catch (\Magento\Framework\Exception\LocalizedException $e) {
            return false;
        }

        return $this->_session->getQuote()->getIsAdminOrder();
    }
}
