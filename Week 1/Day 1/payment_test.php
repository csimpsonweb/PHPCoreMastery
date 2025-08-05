<?php
/*
 * STEP 1: DEFINING THE INTERFACE
 * ==============================
 * An interface is like a CONTRACT that says:
 * "Any class that implements me MUST have these exact methods"
 *
 * Think of it like a job description - it lists what you must be able to do,
 * but not HOW you do it.
 */

interface PaymentInterface {
    // Every payment method MUST be able to process a payment
    // Takes: amount of money (float), Returns: success/failure (bool)
    public function processPayment(float $amount): bool;

    // Every payment method MUST be able to refund
    // Takes: transaction ID (string), Returns: success/failure (bool)
    public function refund(string $transactionId): bool;

    // Every payment method MUST tell us what type it is
    // Takes: nothing, Returns: method name (string)
    public function getPaymentMethod(): string;
}

/*
 * STEP 2: CREDIT CARD IMPLEMENTATION
 * ==================================
 * This class says "I implement PaymentInterface" which means:
 * "I PROMISE to have all the methods that PaymentInterface requires"
 *
 * The "implements" keyword is like signing a contract
 */

class CreditCardPayment implements PaymentInterface {
    // Private properties - only this class can access them
    // These store the credit card details
    private string $cardNumber;
    private string $cardHolder;

    // Constructor - runs when we create a new CreditCardPayment object
    // It sets up the card details
    public function __construct(string $cardNumber, string $cardHolder) {
        $this->cardNumber = $cardNumber;  // Store the card number
        $this->cardHolder = $cardHolder;  // Store the cardholder name
    }

    // This method MUST exist because PaymentInterface requires it
    // This is HOW credit cards process payments (our implementation)
    public function processPayment(float $amount): bool {
        // Show what's happening (in real life, this would be API calls)
        echo "Processing $" . $amount . " payment via Credit Card\n";

        // Security: only show last 4 digits of card
        // substr($this->cardNumber, -4) gets the last 4 characters
        echo "Card: ****" . substr($this->cardNumber, -4) . "\n";
        echo "Holder: " . $this->cardHolder . "\n";

        // Business logic: credit cards have limits
        // Real credit card processing would involve bank APIs
        if ($amount > 0 && $amount <= 10000) {
            echo "✅ Payment successful!\n\n";
            return true;  // Tell caller it worked
        }

        echo "❌ Payment failed!\n\n";
        return false;  // Tell caller it failed
    }

    // This method MUST exist because PaymentInterface requires it
    // This is HOW credit cards handle refunds
    public function refund(string $transactionId): bool {
        echo "Processing refund for transaction: $transactionId\n";
        echo "✅ Refund processed to Credit Card\n\n";
        return true;  // In real life, this might fail sometimes
    }

    // This method MUST exist because PaymentInterface requires it
    // Simple method that returns what type of payment this is
    public function getPaymentMethod(): string {
        return "Credit Card";
    }
}

/*
 * STEP 3: PAYPAL IMPLEMENTATION
 * =============================
 * This is a DIFFERENT class that also implements PaymentInterface
 * It has the SAME methods as CreditCardPayment, but works DIFFERENTLY
 *
 * This shows the power of interfaces - different implementations,
 * same contract!
 */

class PayPalPayment implements PaymentInterface {
    // PayPal only needs an email address (different from credit card)
    private string $email;

    // Constructor for PayPal - only needs email
    public function __construct(string $email) {
        $this->email = $email;
    }

    // Same method name as CreditCard, but DIFFERENT implementation
    // PayPal processes payments differently than credit cards
    public function processPayment(float $amount): bool {
        echo "Processing $" . $amount . " payment via PayPal\n";
        echo "Account: " . $this->email . "\n";

        // PayPal's business logic (different from credit card)
        // PayPal might have different limits or rules
        if ($amount > 0) {
            echo "✅ PayPal payment successful!\n\n";
            return true;
        }

        echo "❌ PayPal payment failed!\n\n";
        return false;
    }

    // Same method name, different implementation
    // PayPal refunds work differently than credit card refunds
    public function refund(string $transactionId): bool {
        echo "Processing PayPal refund for: $transactionId\n";
        echo "✅ Refund sent to PayPal account: " . $this->email . "\n\n";
        return true;
    }

    // Same method name, returns different string
    public function getPaymentMethod(): string {
        return "PayPal";
    }
}

/*
 * STEP 4: PAYMENT PROCESSOR
 * =========================
 * This is the MAGIC of interfaces!
 * This class doesn't care if it gets a CreditCard or PayPal object.
 * It only cares that whatever it gets implements PaymentInterface.
 *
 * This is called POLYMORPHISM - treating different objects the same way
 */

class PaymentProcessor {
    // Look at this method signature carefully:
    // It accepts ANY object that implements PaymentInterface
    // It could be CreditCard, PayPal, or any future payment method!
    public function handlePayment(PaymentInterface $payment, float $amount): void {
        echo "=== Payment Processing Started ===\n";

        // We can call getPaymentMethod() because we KNOW it exists
        // (the interface guarantees it)
        echo "Method: " . $payment->getPaymentMethod() . "\n";

        // We can call processPayment() because we KNOW it exists
        // But we don't know HOW it works - that's up to the specific class
        $success = $payment->processPayment($amount);

        // Handle the result
        if ($success) {
            echo "Payment completed successfully!\n";
        } else {
            echo "Payment processing failed!\n";
        }
        echo "=== End of Transaction ===\n\n";
    }
}

/*
 * STEP 5: TESTING THE SYSTEM
 * ==========================
 * Now we create objects and see how they work together
 */

echo "🎯 Payment System Demo\n";
echo "======================\n\n";

// Create our payment processor (it will handle any payment type)
$processor = new PaymentProcessor();

echo "1️⃣ Testing Credit Card Payment:\n";
// Create a credit card payment object
// This object "implements PaymentInterface"
$creditCard = new CreditCardPayment("1234567812345678", "John Doe");

// Pass it to the processor - the processor doesn't care what type it is!
// It just knows it can call the interface methods
$processor->handlePayment($creditCard, 299.99);

echo "2️⃣ Testing PayPal Payment:\n";
// Create a PayPal payment object
// This ALSO "implements PaymentInterface"
$paypal = new PayPalPayment("john@example.com");

// Pass it to the SAME processor method!
// The processor treats it exactly the same as the credit card
// But the actual processing happens differently
$processor->handlePayment($paypal, 149.50);

echo "3️⃣ Testing Refunds:\n";
// We can call refund directly on our objects
// Each one handles refunds in their own way
$creditCard->refund("TXN123456");  // Credit card refund process
$paypal->refund("PP789012");       // PayPal refund process

/*
 * STEP 6: ADDING A NEW PAYMENT METHOD
 * ===================================
 * This demonstrates the EXTENSIBILITY of interfaces!
 * We can add completely new payment methods without changing ANY existing code.
 *
 * Notice how BankTransferPayment also implements PaymentInterface,
 * which means it MUST have the same three methods, but can implement them
 * in its own unique way.
 */

class BankTransferPayment implements PaymentInterface {
    // Bank transfers need an account number (different data than credit card or PayPal)
    private string $accountNumber;

    // Constructor sets up the bank account details
    public function __construct(string $accountNumber) {
        $this->accountNumber = $accountNumber;
    }

    // Bank transfer implementation of processPayment
    // Notice: same method name, but different business logic
    public function processPayment(float $amount): bool {
        echo "Processing $" . $amount . " via Bank Transfer\n";

        // Security: only show last 4 digits of account number
        echo "Account: ****" . substr($this->accountNumber, -4) . "\n";
        echo "✅ Bank transfer initiated!\n\n";

        // Bank transfers might have different success conditions
        // For this demo, we'll assume they always succeed
        return true;
    }

    // Bank transfer refunds work differently than cards or PayPal
    public function refund(string $transactionId): bool {
        echo "Processing bank refund for: $transactionId\n";
        echo "✅ Refund will appear in 3-5 business days\n\n";
        return true;
    }

    // Identifies this payment method type
    public function getPaymentMethod(): string {
        return "Bank Transfer";
    }
}

echo "4️⃣ Testing New Bank Transfer Payment:\n";
// Create a bank transfer payment object
// This ALSO implements PaymentInterface, just like the others!
$bankTransfer = new BankTransferPayment("9876543210");

// Use the SAME PaymentProcessor with our new payment method!
// The processor doesn't need any changes - it just works!
// This is the magic of interfaces in action
$processor->handlePayment($bankTransfer, 500.00);

echo "5️⃣ Testing Bank Transfer Refund:\n";
// Test the bank transfer refund (notice the different message)
$bankTransfer->refund("BANK789");

echo "✨ All tests completed!\n";

/*
 * WHAT JUST HAPPENED?
 * ===================
 *
 * 1. We defined an INTERFACE (contract) that says "payment methods must have these methods"
 *
 * 2. We created TWO DIFFERENT classes that both follow this contract:
 *    - CreditCardPayment (needs card number and holder)
 *    - PayPalPayment (needs email)
 *
 * 3. We created a PaymentProcessor that works with ANY payment method
 *    (as long as it follows the contract)
 *
 * 4. We tested both payment methods using the SAME processor
 *
 * The beauty is: if we want to add Apple Pay, Google Pay, Bitcoin, etc.
 * we just create new classes that implement PaymentInterface.
 * The PaymentProcessor doesn't need to change at all!
 *
 * This is the power of interfaces - they allow different classes
 * to work together without knowing the details of how each other works.
 */
?>