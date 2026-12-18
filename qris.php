<?php

namespace Pbo\Marketplace;

require_once('./payment.php');

use Pbo\Marketplace\Payment;

class qris extends Payment {
    public function pay() {
        return " Bayar via Qris"
    }

}