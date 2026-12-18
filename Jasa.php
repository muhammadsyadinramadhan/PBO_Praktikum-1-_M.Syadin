<?php

namespace Pbo\Marketplace;

require_once('./produk_jasa.php');
require_once('./payment.php');

use Pbo\Marketplace\Produk;
use Pbo\Marketplace\Payment;

class Jasa extends Produk {

    public function payment(Payment $payment) {
        return $payment->pay();
    }

}