<?php
declare(strict_types=1);

// Name: Nsiah Priscilla Owusuwaa | Student ID: 22450985 | Question 3
require_once __DIR__ . '/PaymentMethod.php';

echo "QUESTION 3: POLYMORPHISM\n";

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB"),
];

$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, 200.00) . "\n";
    $totalFees += $payment->getFee(200.00);
}

echo "Total of all fees: GHS " . number_format($totalFees, 2) . "\n";

try {
    new MobileMoney(Network::Telecel, "12345");
} catch (InvalidArgumentException $error) {
    echo "Invalid mobile money number rejected: " . $error->getMessage() . "\n";
}