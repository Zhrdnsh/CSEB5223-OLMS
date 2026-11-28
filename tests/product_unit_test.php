
<?php

// ============================================
// OLMS - Lab 9: Product Unit Testing
// ============================================

require_once __DIR__ . "/../classes/Product.php";

// Prevent execution through a web browser.
if (PHP_SAPI !== "cli") {
    http_response_code(403);
    exit("Unit tests must be executed through the terminal.");
}

// Testing counters
$total = 0;
$passed = 0;
$failed = 0;

// Test runner
function runTest($id, $description, callable $test)
{
    global $total, $passed, $failed;

    $total++;

    try {
        $test();

        $passed++;

        echo "[PASS] $id - $description" . PHP_EOL;

    } catch (Throwable $e) {

        $failed++;

        echo "[FAIL] $id - $description" . PHP_EOL;
        echo "       Reason: " . $e->getMessage() . PHP_EOL;
    }
}

// Compare expected and actual values.
function assertEqual($expected, $actual)
{
    if ($expected !== $actual) {
        throw new RuntimeException(
            "Expected: " . var_export($expected, true) .
            " | Actual: " . var_export($actual, true)
        );
    }
}

// Verify that invalid input throws an exception.
function assertInvalidArgument(callable $action)
{
    try {
        $action();
    } catch (InvalidArgumentException $e) {
        return;
    }

    throw new RuntimeException(
        "Expected InvalidArgumentException was not thrown."
    );
}

// Testing header
echo "============================================" . PHP_EOL;
echo " OLMS - LAB 9: PRODUCT UNIT TESTING" . PHP_EOL;
echo "============================================" . PHP_EOL;

// ============================================
// 1. PRODUCT ID TESTING
// ============================================

echo PHP_EOL . "--- Product ID Testing ---" . PHP_EOL;

runTest("UT01", "Accept valid product ID", function () {
    $product = new Product();
    $product->setProductID(1);
    assertEqual(1, $product->getProductID());
});

runTest("UT02", "Reject negative product ID", function () {
    $product = new Product();

    assertInvalidArgument(function () use ($product) {
        $product->setProductID(-1);
    });
});

runTest("UT03", "Reject zero product ID", function () {
    $product = new Product();

    assertInvalidArgument(function () use ($product) {
        $product->setProductID(0);
    });
});

// ============================================
// 2. PRODUCT NAME TESTING
// ============================================

echo PHP_EOL . "--- Product Name Testing ---" . PHP_EOL;

runTest("UT04", "Accept valid product name", function () {
    $product = new Product();
    $product->setName("Farm Fresh Milk");
    assertEqual("Farm Fresh Milk", $product->getName());
});

runTest("UT05", "Reject empty product name", function () {
    $product = new Product();

    assertInvalidArgument(function () use ($product) {
        $product->setName("");
    });
});

runTest("UT06", "Trim product name whitespace", function () {
    $product = new Product();
    $product->setName("  Milo  ");
    assertEqual("Milo", $product->getName());
});

runTest("UT07", "Accept 255-byte product name", function () {
    $product = new Product();
    $name = str_repeat("A", 255);

    $product->setName($name);
    assertEqual($name, $product->getName());
});

runTest("UT08", "Reject 256-byte product name", function () {
    $product = new Product();

    assertInvalidArgument(function () use ($product) {
        $product->setName(str_repeat("A", 256));
    });
});

// ============================================
// 3. PRODUCT DESCRIPTION TESTING
// ============================================

echo PHP_EOL . "--- Product Description Testing ---" . PHP_EOL;

runTest("UT09", "Accept valid description", function () {
    $product = new Product();
    $product->setDescription("Fresh full cream milk 1L");

    assertEqual(
        "Fresh full cream milk 1L",
        $product->getDescription()
    );
});

runTest("UT10", "Reject empty description", function () {
    $product = new Product();

    assertInvalidArgument(function () use ($product) {
        $product->setDescription("");
    });
});

runTest("UT11", "Reject description exceeding 255 bytes", function () {
    $product = new Product();

    assertInvalidArgument(function () use ($product) {
        $product->setDescription(str_repeat("A", 256));
    });
});

// ============================================
// 4. PRODUCT PRICE TESTING
// ============================================

echo PHP_EOL . "--- Product Price Testing ---" . PHP_EOL;

runTest("UT12", "Accept valid price", function () {
    $product = new Product();
    $product->setPrice(8.50);
    assertEqual(8.50, $product->getPrice());
});

runTest("UT13", "Reject negative price", function () {
    $product = new Product();

    assertInvalidArgument(function () use ($product) {
        $product->setPrice(-5.00);
    });
});

runTest("UT14", "Reject zero price", function () {
    $product = new Product();

    assertInvalidArgument(function () use ($product) {
        $product->setPrice(0);
    });
});

runTest("UT15", "Reject non-numeric price", function () {
    $product = new Product();

    assertInvalidArgument(function () use ($product) {
        $product->setPrice("abc");
    });
});

runTest("UT16", "Round price to two decimal places", function () {
    $product = new Product();
    $product->setPrice(8.567);
    assertEqual(8.57, $product->getPrice());
});

runTest("UT17", "Reject price exceeding maximum value", function () {
    $product = new Product();

    assertInvalidArgument(function () use ($product) {
        $product->setPrice(100000000);
    });
});

runTest("UT18", "Reject boolean price", function () {
    $product = new Product();

    assertInvalidArgument(function () use ($product) {
        $product->setPrice(true);
    });
});

// ============================================
// 5. EXPIRY DATE TESTING
// ============================================

echo PHP_EOL . "--- Expiry Date Testing ---" . PHP_EOL;

runTest("UT19", "Accept valid expiry date", function () {
    $product = new Product();
    $product->setExpiryDate("2027-12-31");
    assertEqual("2027-12-31", $product->getExpiryDate());
});

runTest("UT20", "Reject incorrect date format", function () {
    $product = new Product();

    assertInvalidArgument(function () use ($product) {
        $product->setExpiryDate("31/12/2027");
    });
});

runTest("UT21", "Reject nonexistent calendar date", function () {
    $product = new Product();

    assertInvalidArgument(function () use ($product) {
        $product->setExpiryDate("2027-02-30");
    });
});

runTest("UT22", "Reject empty expiry date", function () {
    $product = new Product();

    assertInvalidArgument(function () use ($product) {
        $product->setExpiryDate("");
    });
});

// ============================================
// 6. PRODUCT QUANTITY TESTING
// ============================================

echo PHP_EOL . "--- Product Quantity Testing ---" . PHP_EOL;

runTest("UT23", "Accept valid quantity", function () {
    $product = new Product();
    $product->setQuantity(10);
    assertEqual(10, $product->getQuantity());
});

runTest("UT24", "Accept zero quantity", function () {
    $product = new Product();
    $product->setQuantity(0);
    assertEqual(0, $product->getQuantity());
});

runTest("UT25", "Reject negative quantity", function () {
    $product = new Product();

    assertInvalidArgument(function () use ($product) {
        $product->setQuantity(-5);
    });
});

runTest("UT26", "Reject decimal quantity", function () {
    $product = new Product();

    assertInvalidArgument(function () use ($product) {
        $product->setQuantity(2.5);
    });
});

runTest("UT27", "Reject non-numeric quantity", function () {
    $product = new Product();

    assertInvalidArgument(function () use ($product) {
        $product->setQuantity("abc");
    });
});

runTest("UT28", "Accept maximum integer quantity", function () {
    $product = new Product();
    $product->setQuantity(2147483647);

    assertEqual(2147483647, $product->getQuantity());
});

runTest("UT29", "Reject quantity exceeding maximum", function () {
    $product = new Product();

    assertInvalidArgument(function () use ($product) {
        $product->setQuantity(2147483648);
    });
});


// ============================================
// 7. ADDITIONAL PRICE EDGE CASE TESTING
// ============================================

echo PHP_EOL . "--- Additional Edge Case Testing ---" . PHP_EOL;

runTest("UT30", "Accept minimum valid price", function () {
    $product = new Product();
    $product->setPrice(0.01);

    assertEqual(0.01, $product->getPrice());
});

runTest("UT31", "Reject price that rounds to zero", function () {
    $product = new Product();

    assertInvalidArgument(function () use ($product) {
        $product->setPrice(0.001);
    });
});


// ============================================
// TESTING SUMMARY
// ============================================

echo PHP_EOL;
echo "============================================" . PHP_EOL;
echo " UNIT TESTING SUMMARY" . PHP_EOL;
echo "============================================" . PHP_EOL;

echo "Total Test Cases : $total" . PHP_EOL;
echo "Passed           : $passed" . PHP_EOL;
echo "Failed           : $failed" . PHP_EOL;

$successRate = $total > 0
    ? ($passed / $total) * 100
    : 0;

echo "Success Rate     : " .
    number_format($successRate, 2) . "%" . PHP_EOL;

echo "============================================" . PHP_EOL;

if ($failed === 0) {
    echo "RESULT: ALL UNIT TESTS PASSED!" . PHP_EOL;
} else {
    echo "RESULT: SOME UNIT TESTS FAILED!" . PHP_EOL;
}

exit($failed === 0 ? 0 : 1);
