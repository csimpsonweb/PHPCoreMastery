<?php
/*
 * ========================================================================
 * AFTERNOON SESSION: ABSTRACT CLASSES IN PHP
 * ========================================================================
 *
 * WHAT ARE ABSTRACT CLASSES?
 * ==========================
 *
 * Abstract classes are PARTIALLY IMPLEMENTED classes that serve as blueprints.
 * Think of them like a house plan where:
 * - Some rooms are fully designed (concrete methods)
 * - Some rooms are just marked "bedroom" - you decide the details (abstract methods)
 * - You can't live in the blueprint itself (can't instantiate abstract classes)
 *
 * ABSTRACT CLASSES vs INTERFACES:
 * ===============================
 *
 * Interface:                    Abstract Class:
 * - Pure contract               - Partial implementation
 * - No properties               - Can have properties
 * - No method bodies            - Can mix concrete + abstract methods
 * - Multiple inheritance        - Single inheritance only
 * - "can do" relationship       - "is a" relationship
 *
 * WHEN TO USE ABSTRACT CLASSES:
 * =============================
 *
 * ✅ Use Abstract Classes When:
 * - You have common functionality to share between related classes
 * - You need to enforce certain methods in child classes
 * - You have properties or state that needs to be shared
 * - There's a clear "is-a" relationship (Circle IS A Shape)
 *
 * ❌ Don't Use Abstract Classes When:
 * - Classes are unrelated (use interfaces instead)
 * - You need multiple inheritance
 * - You just want to define a contract without shared code
 */

/*
 * ========================================================================
 * PART 1: SHAPE SYSTEM - DEMONSTRATING ABSTRACT CLASSES
 * ========================================================================
 */

/*
 * ABSTRACT SHAPE CLASS
 * ====================
 * This is our abstract base class. Notice the "abstract" keyword.
 *
 * This class contains:
 * 1. CONCRETE METHODS: Fully implemented methods that all shapes can use
 * 2. ABSTRACT METHODS: Method signatures that child classes MUST implement
 * 3. PROPERTIES: Shared data that all shapes need
 * 4. CONSTRUCTOR: Common setup code for all shapes
 */

abstract class Shape {
    // SHARED PROPERTIES - all shapes have these
    protected string $color;           // Protected = child classes can access
    protected static int $shapeCount = 0;  // Static = shared across all instances

    /*
     * CONSTRUCTOR - runs when any shape is created
     * This is CONCRETE (fully implemented) - all child classes get this behavior
     */
    public function __construct(string $color) {
        $this->color = $color;
        self::$shapeCount++;           // Increment total shape count
        echo "🎨 Created a new " . $this->getShapeName() . " in " . $color . "\n";
    }

    /*
     * CONCRETE METHOD #1 - Color management
     * All shapes inherit this exact behavior - no need to reimplement
     */
    public function getColor(): string {
        return $this->color;
    }

    /*
     * CONCRETE METHOD #2 - Change color
     * Shared functionality that all shapes can use
     */
    public function setColor(string $color): void {
        $oldColor = $this->color;
        $this->color = $color;
        echo "🎨 Changed " . $this->getShapeName() . " color from " . $oldColor . " to " . $color . "\n";
    }

    /*
     * CONCRETE METHOD #3 - Description with shared logic
     * Uses both concrete properties and abstract methods
     */
    public function describe(): string {
        return "This is a " . $this->color . " " . $this->getShapeName() .
            " with an area of " . round($this->calculateArea(), 2) . " square units.";
    }

    /*
     * CONCRETE METHOD #4 - Static method for tracking
     * Useful for debugging or statistics
     */
    public static function getShapeCount(): int {
        return self::$shapeCount;
    }

    /*
     * CONCRETE METHOD #5 - Compare areas
     * This shows how abstract classes can have complex shared logic
     */
    public function isLargerThan(Shape $otherShape): bool {
        return $this->calculateArea() > $otherShape->calculateArea();
    }

    /*
     * ABSTRACT METHODS - MUST be implemented by child classes
     * =====================================================
     * These define the "contract" that child classes must follow,
     * but each child class implements them differently.
     *
     * Notice: no method body, just the signature ending with semicolon
     */

    // Every shape must be able to calculate its area, but HOW depends on the shape
    abstract public function calculateArea(): float;

    // Every shape must be able to calculate its perimeter, but the formula varies
    abstract public function calculatePerimeter(): float;

    // Every shape must identify itself, but each has a different name
    abstract public function getShapeName(): string;
}

/*
 * ========================================================================
 * CIRCLE CLASS - CONCRETE IMPLEMENTATION OF ABSTRACT SHAPE
 * ========================================================================
 */

/*
 * Circle "extends" Shape, meaning:
 * 1. It inherits ALL the concrete methods from Shape
 * 2. It MUST implement ALL the abstract methods from Shape
 * 3. It can add its own unique methods
 * 4. It can override inherited methods if needed
 */
class Circle extends Shape {
    // UNIQUE PROPERTY - only circles have radius
    private float $radius;

    /*
     * CONSTRUCTOR - calls parent constructor then does circle-specific setup
     */
    public function __construct(string $color, float $radius) {
        // Call the parent constructor first (this increments shape count)
        parent::__construct($color);

        // Then do circle-specific setup
        $this->radius = $radius;
        echo "📏 Radius set to: " . $radius . " units\n\n";
    }

    /*
     * IMPLEMENTING ABSTRACT METHOD #1
     * Each shape calculates area differently - circles use πr²
     */
    public function calculateArea(): float {
        return pi() * pow($this->radius, 2);
    }

    /*
     * IMPLEMENTING ABSTRACT METHOD #2
     * Circles calculate perimeter as 2πr
     */
    public function calculatePerimeter(): float {
        return 2 * pi() * $this->radius;
    }

    /*
     * IMPLEMENTING ABSTRACT METHOD #3
     * Simple identification method
     */
    public function getShapeName(): string {
        return "circle";
    }

    /*
     * CIRCLE-SPECIFIC METHODS
     * These are unique to circles - rectangles don't have these
     */
    public function getRadius(): float {
        return $this->radius;
    }

    public function getDiameter(): float {
        return $this->radius * 2;
    }

    /*
     * CIRCLE-SPECIFIC METHOD - resize the circle
     */
    public function resize(float $newRadius): void {
        $oldRadius = $this->radius;
        $this->radius = $newRadius;
        echo "📏 Resized circle from radius " . $oldRadius . " to " . $newRadius . "\n";
    }
}

/*
 * ========================================================================
 * RECTANGLE CLASS - ANOTHER CONCRETE IMPLEMENTATION
 * ========================================================================
 */

/*
 * Rectangle also extends Shape but implements the abstract methods differently
 */
class Rectangle extends Shape {
    // UNIQUE PROPERTIES - rectangles have width and height, not radius
    private float $width;
    private float $height;

    /*
     * CONSTRUCTOR - different parameters than Circle
     */
    public function __construct(string $color, float $width, float $height) {
        // Always call parent constructor first
        parent::__construct($color);

        // Rectangle-specific setup
        $this->width = $width;
        $this->height = $height;
        echo "📏 Dimensions set to: " . $width . " x " . $height . " units\n\n";
    }

    /*
     * IMPLEMENTING ABSTRACT METHOD #1
     * Rectangles calculate area as width × height
     */
    public function calculateArea(): float {
        return $this->width * $this->height;
    }

    /*
     * IMPLEMENTING ABSTRACT METHOD #2
     * Rectangles calculate perimeter as 2(width + height)
     */
    public function calculatePerimeter(): float {
        return 2 * ($this->width + $this->height);
    }

    /*
     * IMPLEMENTING ABSTRACT METHOD #3
     * Rectangle identification
     */
    public function getShapeName(): string {
        return "rectangle";
    }

    /*
     * RECTANGLE-SPECIFIC METHODS
     */
    public function getWidth(): float {
        return $this->width;
    }

    public function getHeight(): float {
        return $this->height;
    }

    /*
     * RECTANGLE-SPECIFIC METHOD - check if it's actually a square
     */
    public function isSquare(): bool {
        return $this->width === $this->height;
    }

    /*
     * RECTANGLE-SPECIFIC METHOD - resize the rectangle
     */
    public function resize(float $newWidth, float $newHeight): void {
        echo "📏 Resized rectangle from " . $this->width . "x" . $this->height .
            " to " . $newWidth . "x" . $newHeight . "\n";
        $this->width = $newWidth;
        $this->height = $newHeight;
    }
}

/*
 * ========================================================================
 * SHAPE CALCULATOR - UTILITY CLASS THAT WORKS WITH ANY SHAPE
 * ========================================================================
 */

/*
 * This class demonstrates POLYMORPHISM with abstract classes
 * It can work with ANY shape (Circle, Rectangle, or future shapes)
 * because they all extend the Shape abstract class
 */
class ShapeCalculator {
    /*
     * Compare two shapes - works with ANY combination of shapes
     * This method shows how abstract classes enable polymorphism
     */
    public function compareAreas(Shape $shape1, Shape $shape2): void {
        echo "🔍 COMPARISON ANALYSIS\n";
        echo "===================\n";

        // We can call these methods because ALL shapes have them
        // (either inherited concrete methods or implemented abstract methods)
        $area1 = $shape1->calculateArea();
        $area2 = $shape2->calculateArea();

        echo $shape1->describe() . "\n";
        echo $shape2->describe() . "\n\n";

        // Use the isLargerThan method (inherited from Shape)
        if ($shape1->isLargerThan($shape2)) {
            echo "🏆 The " . $shape1->getShapeName() . " has the larger area!\n";
        } elseif ($shape2->isLargerThan($shape1)) {
            echo "🏆 The " . $shape2->getShapeName() . " has the larger area!\n";
        } else {
            echo "🤝 Both shapes have equal areas!\n";
        }
        echo "\n";
    }

    /*
     * Calculate total area of multiple shapes
     * Works with arrays containing ANY mix of shape types
     */
    public function getTotalArea(array $shapes): float {
        $totalArea = 0;
        echo "🧮 CALCULATING TOTAL AREA\n";
        echo "========================\n";

        foreach ($shapes as $index => $shape) {
            if ($shape instanceof Shape) {  // Type checking for safety
                $area = $shape->calculateArea();
                echo ($index + 1) . ". " . $shape->getShapeName() .
                    " (" . $shape->getColor() . "): " . round($area, 2) . " sq units\n";
                $totalArea += $area;
            }
        }

        echo "📊 Total combined area: " . round($totalArea, 2) . " square units\n\n";
        return $totalArea;
    }

    /*
     * Find the largest shape in a collection
     */
    public function findLargestShape(array $shapes): ?Shape {
        if (empty($shapes)) {
            return null;
        }

        $largest = $shapes[0];
        foreach ($shapes as $shape) {
            if ($shape instanceof Shape && $shape->isLargerThan($largest)) {
                $largest = $shape;
            }
        }

        echo "🎯 Largest shape: " . $largest->describe() . "\n\n";
        return $largest;
    }
}

/*
 * ========================================================================
 * TESTING THE SHAPE SYSTEM
 * ========================================================================
 */

echo "🎨 ABSTRACT CLASSES DEMO: SHAPE SYSTEM\n";
echo "=====================================\n\n";

echo "📍 STEP 1: Creating Different Shapes\n";
echo "-----------------------------------\n";

// Create various shapes - notice they all use the same abstract base class
$circle = new Circle("red", 5);
$rectangle = new Rectangle("blue", 10, 6);
$square = new Rectangle("green", 4, 4);  // A square is just a special rectangle

echo "📊 Total shapes created so far: " . Shape::getShapeCount() . "\n\n";

echo "📍 STEP 2: Using Inherited Methods\n";
echo "---------------------------------\n";

// All shapes inherit these methods from the abstract Shape class
echo "Circle description: " . $circle->describe() . "\n";
echo "Rectangle description: " . $rectangle->describe() . "\n";
echo "Square description: " . $square->describe() . "\n\n";

echo "📍 STEP 3: Using Shape-Specific Methods\n";
echo "--------------------------------------\n";

// These methods are unique to each shape type
echo "Circle diameter: " . $circle->getDiameter() . " units\n";
echo "Rectangle is square: " . ($rectangle->isSquare() ? "Yes" : "No") . "\n";
echo "Square is square: " . ($square->isSquare() ? "Yes" : "No") . "\n\n";

echo "📍 STEP 4: Demonstrating Polymorphism\n";
echo "------------------------------------\n";

// The calculator works with ANY shape because they all extend Shape
$calculator = new ShapeCalculator();
$calculator->compareAreas($circle, $rectangle);
$calculator->compareAreas($rectangle, $square);

echo "📍 STEP 5: Working with Collections\n";
echo "----------------------------------\n";

$shapes = [$circle, $rectangle, $square];
$calculator->getTotalArea($shapes);
$calculator->findLargestShape($shapes);

echo "📍 STEP 6: Modifying Shapes\n";
echo "--------------------------\n";

// Test the shape-specific modification methods
$circle->setColor("purple");  // Inherited method
$circle->resize(7);           // Circle-specific method

$rectangle->setColor("orange"); // Inherited method
$rectangle->resize(12, 8);      // Rectangle-specific method

echo "\n";

/*
 * ========================================================================
 * PART 2: LOGGING SYSTEM - ADVANCED ABSTRACT CLASS EXAMPLE
 * ========================================================================
 */

/*
 * ABSTRACT LOGGER CLASS
 * =====================
 * This is a more advanced example showing how abstract classes can:
 * 1. Implement complex shared logic
 * 2. Define abstract methods for customization points
 * 3. Provide template methods that use both concrete and abstract methods
 * 4. Handle configuration and state management
 */

abstract class Logger {
    // SHARED PROPERTIES - all loggers need these
    protected string $logLevel;
    protected array $validLevels = ['DEBUG', 'INFO', 'WARNING', 'ERROR', 'CRITICAL'];
    protected bool $includeTimestamp;
    protected bool $includeLevel;

    /*
     * CONSTRUCTOR - common setup for all loggers
     * Notice the parameter validation - this logic is shared
     */
    public function __construct(string $logLevel = 'INFO', bool $includeTimestamp = true, bool $includeLevel = true) {
        // Validation logic - shared across all logger types
        if (!in_array($logLevel, $this->validLevels)) {
            throw new InvalidArgumentException("Invalid log level: $logLevel. Must be one of: " . implode(', ', $this->validLevels));
        }

        $this->logLevel = $logLevel;
        $this->includeTimestamp = $includeTimestamp;
        $this->includeLevel = $includeLevel;

        echo "📝 " . $this->getLoggerType() . " logger initialized with level: " . $logLevel . "\n";
    }

    /*
     * CONCRETE METHOD - Message formatting
     * This complex logic is shared by ALL logger types
     */
    protected function formatMessage(string $level, string $message): string {
        $parts = [];

        // Add timestamp if requested
        if ($this->includeTimestamp) {
            $parts[] = '[' . date('Y-m-d H:i:s') . ']';
        }

        // Add log level if requested
        if ($this->includeLevel) {
            $parts[] = '[' . $level . ']';
        }

        // Add the actual message
        $parts[] = $message;

        return implode(' ', $parts);
    }

    /*
     * CONCRETE METHOD - Level checking logic
     * Complex business logic shared by all loggers
     */
    protected function shouldLog(string $level): bool {
        $levelPriority = array_search($level, $this->validLevels);
        $currentPriority = array_search($this->logLevel, $this->validLevels);

        // Only log if the message level is >= current minimum level
        return $levelPriority !== false && $levelPriority >= $currentPriority;
    }

    /*
     * CONCRETE METHODS - Public logging interface
     * These methods use the "template method" pattern:
     * 1. Check if we should log (concrete method)
     * 2. Format the message (concrete method)
     * 3. Write the log (abstract method - each logger implements differently)
     */

    public function debug(string $message): void {
        if ($this->shouldLog('DEBUG')) {
            $this->writeLog('DEBUG', $message);
        }
    }

    public function info(string $message): void {
        if ($this->shouldLog('INFO')) {
            $this->writeLog('INFO', $message);
        }
    }

    public function warning(string $message): void {
        if ($this->shouldLog('WARNING')) {
            $this->writeLog('WARNING', $message);
        }
    }

    public function error(string $message): void {
        if ($this->shouldLog('ERROR')) {
            $this->writeLog('ERROR', $message);
        }
    }

    public function critical(string $message): void {
        if ($this->shouldLog('CRITICAL')) {
            $this->writeLog('CRITICAL', $message);
        }
    }

    /*
     * CONCRETE METHOD - Get current configuration
     */
    public function getConfiguration(): array {
        return [
            'type' => $this->getLoggerType(),
            'level' => $this->logLevel,
            'includeTimestamp' => $this->includeTimestamp,
            'includeLevel' => $this->includeLevel
        ];
    }

    /*
     * ABSTRACT METHODS - Must be implemented by each logger type
     * ========================================================
     */

    // Each logger writes to different destinations (file, console, database, etc.)
    abstract protected function writeLog(string $level, string $message): void;

    // Each logger identifies itself differently
    abstract protected function getLoggerType(): string;
}

/*
 * ========================================================================
 * FILE LOGGER - CONCRETE IMPLEMENTATION
 * ========================================================================
 */

/*
 * FileLogger writes logs to files on disk
 * It inherits all the formatting and level logic from Logger
 */
class FileLogger extends Logger {
    private string $logFile;

    /*
     * Constructor - extends parent with file-specific setup
     */
    public function __construct(string $logFile, string $logLevel = 'INFO', bool $includeTimestamp = true, bool $includeLevel = true) {
        // Call parent constructor first
        parent::__construct($logLevel, $includeTimestamp, $includeLevel);

        // File-specific setup
        $this->logFile = $logFile;

        // Create directory if it doesn't exist
        $dir = dirname($logFile);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
            echo "📁 Created log directory: " . $dir . "\n";
        }

        echo "📄 Log file set to: " . $logFile . "\n\n";
    }

    /*
     * IMPLEMENTING ABSTRACT METHOD - File-specific writing
     */
    protected function writeLog(string $level, string $message): void {
        // Use the inherited formatMessage method
        $formattedMessage = $this->formatMessage($level, $message);

        // Write to file (this is file-specific logic)
        $result = file_put_contents($this->logFile, $formattedMessage . "\n", FILE_APPEND | LOCK_EX);

        if ($result === false) {
            echo "❌ Failed to write to log file: " . $this->logFile . "\n";
        }
    }

    /*
     * IMPLEMENTING ABSTRACT METHOD - Logger identification
     */
    protected function getLoggerType(): string {
        return "File";
    }

    /*
     * FILE LOGGER SPECIFIC METHOD
     */
    public function getLogFileSize(): int {
        return file_exists($this->logFile) ? filesize($this->logFile) : 0;
    }

    public function clearLogFile(): void {
        if (file_exists($this->logFile)) {
            file_put_contents($this->logFile, '');
            echo "🗑️ Log file cleared: " . $this->logFile . "\n";
        }
    }
}

/*
 * ========================================================================
 * CONSOLE LOGGER - ANOTHER CONCRETE IMPLEMENTATION
 * ========================================================================
 */

/*
 * ConsoleLogger outputs logs to the terminal/console
 * It shares the same base functionality but outputs differently
 */
class ConsoleLogger extends Logger {
    // Console-specific properties for colored output
    private array $colors = [
        'DEBUG' => "\033[36m",      // Cyan
        'INFO' => "\033[32m",       // Green
        'WARNING' => "\033[33m",    // Yellow
        'ERROR' => "\033[31m",      // Red
        'CRITICAL' => "\033[35m",   // Magenta
    ];
    private string $resetColor = "\033[0m";
    private bool $useColors;

    /*
     * Constructor with console-specific options
     */
    public function __construct(string $logLevel = 'INFO', bool $useColors = true, bool $includeTimestamp = true, bool $includeLevel = true) {
        parent::__construct($logLevel, $includeTimestamp, $includeLevel);
        $this->useColors = $useColors;

        echo "🖥️ Console output " . ($useColors ? "with colors" : "without colors") . "\n\n";
    }

    /*
     * IMPLEMENTING ABSTRACT METHOD - Console-specific writing
     */
    protected function writeLog(string $level, string $message): void {
        // Use inherited formatting
        $formattedMessage = $this->formatMessage($level, $message);

        // Add colors if enabled (console-specific feature)
        if ($this->useColors && isset($this->colors[$level])) {
            $coloredMessage = $this->colors[$level] . $formattedMessage . $this->resetColor;
            echo $coloredMessage . "\n";
        } else {
            echo $formattedMessage . "\n";
        }
    }

    /*
     * IMPLEMENTING ABSTRACT METHOD
     */
    protected function getLoggerType(): string {
        return "Console";
    }

    /*
     * CONSOLE LOGGER SPECIFIC METHODS
     */
    public function toggleColors(): void {
        $this->useColors = !$this->useColors;
        echo "🎨 Colors " . ($this->useColors ? "enabled" : "disabled") . "\n";
    }
}

/*
 * ========================================================================
 * DATABASE LOGGER - THIRD CONCRETE IMPLEMENTATION
 * ========================================================================
 */

/*
 * DatabaseLogger simulates logging to a database
 * Shows how different loggers can have completely different storage mechanisms
 */
class DatabaseLogger extends Logger {
    private array $logEntries = [];  // Simulated database table
    private string $tableName;

    public function __construct(string $tableName = 'application_logs', string $logLevel = 'INFO') {
        parent::__construct($logLevel);
        $this->tableName = $tableName;
        echo "🗄️ Database table: " . $tableName . "\n\n";
    }

    /*
     * IMPLEMENTING ABSTRACT METHOD - Database-specific writing
     */
    protected function writeLog(string $level, string $message): void {
        // Create a database-style record
        $logEntry = [
            'id' => count($this->logEntries) + 1,
            'timestamp' => date('Y-m-d H:i:s'),
            'level' => $level,
            'message' => $message,
            'created_at' => time()
        ];

        // "Insert" into our simulated database
        $this->logEntries[] = $logEntry;

        // Show what would happen in a real database
        echo "💾 DB INSERT: [" . $level . "] " . $message . " (ID: " . $logEntry['id'] . ")\n";
    }

    protected function getLoggerType(): string {
        return "Database";
    }

    /*
     * DATABASE LOGGER SPECIFIC METHODS
     */
    public function getLogCount(): int {
        return count($this->logEntries);
    }

    public function getLogsByLevel(string $level): array {
        return array_filter($this->logEntries, function($entry) use ($level) {
            return $entry['level'] === $level;
        });
    }

    public function clearLogs(): void {
        $count = count($this->logEntries);
        $this->logEntries = [];
        echo "🗑️ Cleared " . $count . " log entries from database\n";
    }
}

/*
 * ========================================================================
 * TESTING THE LOGGING SYSTEM
 * ========================================================================
 */

echo "📝 ABSTRACT CLASSES DEMO: LOGGING SYSTEM\n";
echo "========================================\n\n";

echo "📍 STEP 1: Creating Different Logger Types\n";
echo "-----------------------------------------\n";

// Create different loggers - all extend the same abstract class
$fileLogger = new FileLogger('logs/app.log', 'DEBUG');
$consoleLogger = new ConsoleLogger('WARNING', true);
$dbLogger = new DatabaseLogger('app_logs', 'INFO');

echo "📍 STEP 2: Testing Log Levels\n";
echo "----------------------------\n";

// Test the file logger (DEBUG level - logs everything)
echo "🔍 Testing File Logger (DEBUG level):\n";
$fileLogger->debug('Application started');
$fileLogger->info('User logged in: john@example.com');
$fileLogger->warning('Low disk space detected');
$fileLogger->error('Database connection failed');
$fileLogger->critical('System overload - shutting down');

echo "\n🔍 Testing Console Logger (WARNING level - only warnings and above):\n";
$consoleLogger->debug('This debug message will not appear');
$consoleLogger->info('This info message will not appear');
$consoleLogger->warning('This warning WILL appear');
$consoleLogger->error('This error WILL appear');
$consoleLogger->critical('This critical message WILL appear');

echo "\n🔍 Testing Database Logger (INFO level):\n";
$dbLogger->debug('This debug will not be logged');
$dbLogger->info('User action recorded');
$dbLogger->warning('Cache miss detected');
$dbLogger->error('Payment processing failed');

echo "\n📍 STEP 3: Logger-Specific Features\n";
echo "----------------------------------\n";

// File logger specific features
echo "📄 File logger log size: " . $fileLogger->getLogFileSize() . " bytes\n";

// Database logger specific features
echo "🗄️ Database logger entry count: " . $dbLogger->getLogCount() . "\n";
echo "🗄️ Error entries: " . count($dbLogger->getLogsByLevel('ERROR')) . "\n";

// Console logger specific features
echo "🎨 Toggling console colors:\n";
$consoleLogger->toggleColors();
$consoleLogger->info('This message has no colors');
$consoleLogger->toggleColors();
$consoleLogger->info('This message has colors again');

echo "\n📍 STEP 4: Configuration Information\n";
echo "-----------------------------------\n";

// All loggers inherit the getConfiguration method
echo "File Logger Config: " . json_encode($fileLogger->getConfiguration()) . "\n";
echo "Console Logger Config: " . json_encode($consoleLogger->getConfiguration()) . "\n";
echo "Database Logger Config: " . json_encode($dbLogger->getConfiguration()) . "\n";

echo "\n✨ Abstract Classes Demo Completed!\n\n";

/*
 * ========================================================================
 * FINAL SUMMARY: WHAT WE LEARNED ABOUT ABSTRACT CLASSES
 * ========================================================================
 *
 * KEY CONCEPTS DEMONSTRATED:
 * =========================
 *
 * 1. 🏗️ PARTIAL IMPLEMENTATION
 *    - Abstract classes can have both complete methods and method signatures
 *    - Concrete methods are inherited by all child classes
 *    - Abstract methods must be implemented by child classes
 *
 * 2. 🔄 CODE REUSE
 *    - Complex shared logic (formatting, validation, configuration) lives in one place
 *    - Child classes get all this functionality for free
 *    - No code duplication across similar classes
 *
 * 3. 🎯 ENFORCED CONTRACTS
 *    - Abstract methods ensure all child classes have required functionality
 *    - Compile-time checking prevents missing implementations
 *    - Guarantees consistent interface across all implementations
 *
 * 4. 🔀 POLYMORPHISM
 *    - ShapeCalculator works with any Shape (Circle, Rectangle, future shapes)
 *    - Logger arrays can contain any mix of logger types
 *    - Same code works with different implementations
 *
 * 5. 🎨 TEMPLATE METHOD PATTERN
 *    - Logger.info() method shows this pattern:
 *      a) Check if should log (concrete method)
 *      b) Format message (concrete method)
 *      c) Write log (abstract method - varies by implementation)
 *    - Defines the algorithm structure while allowing customization
 *
 * 6. 📊 STATE MANAGEMENT
 *    - Abstract classes can have properties and constructors
 *    - Shared state (color, logLevel) managed in one place
 *    - Child classes can add their own state (radius, logFile)
 *
 * WHEN TO USE ABSTRACT CLASSES:
 * =============================
 *
 * ✅ Perfect for:
 *    - Related classes that share common functionality (Shape hierarchy)
 *    - Template method pattern (Logger with shared formatting but different output)
 *    - Enforcing method implementation while providing shared code
 *    - "Is-a" relationships (Circle IS A Shape, FileLogger IS A Logger)
 *    - Managing shared state and configuration
 *
 * ❌ Not suitable for:
 *    - Unrelated classes that just need the same methods (use interfaces)
 *    - Multiple inheritance scenarios (PHP allows only single inheritance)
 *    - Pure contracts without any shared implementation (use interfaces)
 *
 * REAL-WORLD EXAMPLES:
 * ===================
 *
 * This pattern is everywhere in professional PHP:
 *
 * 🌐 Web Frameworks:
 *    - Abstract Controller class with shared authentication, validation
 *    - Concrete controllers implement specific actions
 *
 * 🗄️ Database Systems:
 *    - Abstract Database class with connection management, query logging
 *    - MySQL, PostgreSQL, SQLite drivers implement specific query methods
 *
 * 📧 Email Systems:
 *    - Abstract Mailer with shared headers, encoding, validation
 *    - SMTP, SendGrid, Mailgun mailers implement specific sending logic
 *
 * 🎮 Game Development:
 *    - Abstract GameObject with position, collision detection
 *    - Player, Enemy, Projectile classes implement specific behaviors
 *
 * 💰 E-commerce:
 *    - Abstract PaymentGateway with shared logging, error handling
 *    - Stripe, PayPal, Square gateways implement specific API calls
 *
 * COMPARISON WITH INTERFACES:
 * ==========================
 *
 * We used INTERFACES this morning for payments because:
 * - Payment methods are unrelated (credit cards ≠ PayPal ≠ bank transfers)
 * - No shared functionality needed
 * - Pure contract definition
 *
 * We used ABSTRACT CLASSES this afternoon because:
 * - Shapes have shared properties (color, area calculations)
 * - Loggers have complex shared logic (formatting, level checking)
 * - Clear inheritance hierarchies
 * - Significant code reuse opportunities
 *
 * NEXT STEPS:
 * ==========
 *
 * 🚀 Try These Exercises:
 *
 * 1. Add a Triangle class to the Shape system
 *    - Needs three sides for perimeter calculation
 *    - Uses Heron's formula for area: √(s(s-a)(s-b)(s-c)) where s = (a+b+c)/2
 *
 * 2. Add an EmailLogger to the logging system
 *    - Sends critical errors via email
 *    - Batches non-critical messages
 *
 * 3. Create an abstract Vehicle class
 *    - Shared: color, speed, fuel level
 *    - Abstract: startEngine(), getMaxSpeed(), getFuelType()
 *    - Concrete: Car, Motorcycle, Truck classes
 *
 * 🎯 Key Takeaways:
 * - Abstract classes are about SHARING code while ENFORCING contracts
 * - They're perfect when you have a family of related classes
 * - Use them when you have significant shared functionality
 * - They enable powerful design patterns like Template Method
 * - They make your code more maintainable and less repetitive
 *
 * Remember: The goal isn't to use abstract classes everywhere, but to recognize
 * when they're the right tool for the job. They shine when you have related
 * classes that can benefit from shared implementation!
 */