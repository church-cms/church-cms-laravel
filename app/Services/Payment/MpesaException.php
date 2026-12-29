<?php

namespace App\Services\Payment;

/**
 * M-Pesa error whose message is safe to show to the donor/admin
 * (missing configuration, rejected credentials, invalid phone number).
 */
class MpesaException extends \RuntimeException
{
}
