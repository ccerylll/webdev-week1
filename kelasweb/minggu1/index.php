<?php

echo "<h1>praktek PHP</h1>";
echo "<h1>Cherryl callista - 0806022410023</h1>";
echo "<h2>Testing Naming Conventions</h2>";

echo "1. PHP opening/closing tag<br>";
echo "PHP menggunakan tag pembuka &lt;?php dan tag penutup ?&gt; untuk menulis kode.<br>";
echo "Contoh kode:<br>";
echo '<pre>
&lt;?php
    echo "Hello World";
?&gt;
</pre>';
// if there's no closing tag the rest of the file will be considered PHP

echo "2. Short syntax for PHP echo<br>";
echo "Short echo syntax menggunakan <?= ... ?> untuk menampilkan output.<br>";
echo "Contoh kode:<br>";
echo '<pre>&lt;?= "Hello World" ?&gt;</pre>';

echo "3. Enable strict typing (first line of your PHP file)<br>";
echo "Strict type set to 1 berarti PHP tidak akan mengubah tipe data secara otomatis.<br>";
echo "Contoh kode:<br>";
echo '<pre>declare(strict_types=1);</pre>';

echo "4. Include a PHP file<br>";
echo "If your file needs another file to work";
echo "Contoh kode:<br>";
echo '<pre>require "app/Product.php";</pre>';

echo "5. Create and use a namespace<br>";
echo "Contoh kode:<br>";
echo "namespace App";
echo '<pre> require "use App\Product";</pre>';

echo "6. Others";

$firstName = 'Mike';  // camelCase
function updateProduct() {} // camelCase
class ProductItem {} // StudlyCaps
const ACCESS_KEY = '123abc'; // all upper case with underscore separators

echo "<h3>Output & Input</h3>";

echo 'Hello World'; // Normal echo

// Debug output
$names = "Chibi";
$products = ["Apple", "Orange", "Banana"];

echo "<pre>";
var_dump($names);
echo "</pre>";

echo "<pre>";
print_r($products);
echo "</pre>";

// Input from console
$name = readline('What is your name : ');

echo "<h3>Variables Declaration</h3>";

$name = 'Mike'; //string
$isActive = true; //boolean
$number = 25; //integer
$amount = 99.95; //float
$fruits = ['orange', 'apple', 'banana']; //array
const MAX_USERS = 50; //constant
define('MAX_USERS2', 50); //constant

// Assign 'by reference' with the & keyword
$name_2 = &$name_1;

// Type conversion
$age = (int)readline('Your age: ');
echo 'Your age is' . (string)$age;

echo gettype($age); // int

echo is_int($age); // true
echo is_float(12.5); // true
echo is_string($name); // true

echo "<h3>Strings</h3>";

//sting can use single quote
$name = 'Chibi';
//or double quote
$name = "Chibi";

// Double quote string can escape characters \n = new line  \t = tab  \\ = backslash
echo "Hello Mike\nHello David";
//jika di browser tidak membaca /n maka gunakan <br>

// string concat
echo 'Hello ' . $name . "<br>";

// string length
echo strlen($name) . "<br>";
// menghitung ada berapa huruf pada variabel name

// Remove space(s) before and after
$text = "   Hello World   ";
echo trim($text) . "<br>";
// Output: Hello World

// Convert to lowercase / uppercase
$email = "Chibi@Example.COM";
$name = "Chibi";
echo strtolower($email) . "<br>";   // Output: chibi@example.com
echo strtoupper($name) . "<br>";    // Output: CHIBI

// Converts the first character to uppercase
echo ucfirst($name) . "<br>";  // 'Chibi'

$text = "Saya suka makan apel";
echo str_replace('a', 'b', $text) . "<br>";

// String Contains (PHP 8)
echo str_contains($name, 'ke') ? 'true' : 'false';
echo "<br>";
//jika substring tidak di temukan dalam string maka akan mengembalikan nilai false
$name = "Chibi";
echo str_contains($name, 'bi') ? 'true' : 'false';
echo "<br>";
//jika substring di temukan dalam string maka akan mengembalikan nilai true

// Find numeric position of first occurrence
$pos = strpos($name, 'k'); # 2

// Returns portion of string (offset / length)
$name = "Mike";
$pos = 2;
echo substr($name, 0, $pos); // Mi

echo "<h3>Numbers</h3>";

// Shortcut addition assignment
$value = 10;
$value++; // 11
echo $value . "<br>";
// atau
$value += 1; // 11


// Shortcut subtraction assignment
$value = 10;
$value--; // 9
echo $value . "<br>";
// or
$value -= 1; // 9

// Check if numeric
echo is_numeric('59.99') ? 'true' : 'false'; // true
echo "<br>";
//jika string adalah angka maka akan mengembalikan nilai true

// Round a number
echo round(0.80) . "<br>"; // returns 1
//membulatkan angka ke bilangan bulat terdekat

// Round a number with precision
echo round(1.49356, 2) . "<br>";  // returns 1.49
//mengambil 2 angka di belakang koma

// Random number 
echo(rand(10, 100)); # 89
//memilih angka random dari 10 sampai 100

echo "<h3>conditionals</h3>";

// If / elseif / else
$condition = 10;

if ($condition == 10) {
    echo 'condition 10<br>';
} elseif ($condition == 5) {
    echo 'condition 5<br>';
} else {
    echo 'all other conditions<br>';
}
// jika kondisi nya 10 maka tulis 10, jika 5 maka tulis 5, selain itu tulis all other conditions

// And condition = &&
$condition = 10;
$condition2 = 5;

if ($condition === 10 && $condition2 === 5) {
    echo '10 and 5<br>';
}

// Or condition = ||
if ($condition === 10 || $condition2 === 5) {
    echo '10 or 5<br>';
}

// One line 
$isActive = true;
if ($isActive) echo 'active<br>';

// Null check
$name = null;

if (is_null($name)) {
    echo "Name is null<br>";
}

// Comparison operations
// ==   // sama dengan, tanpa cek tipe data
// ===  // sama dengan, dengan cek tipe data
// !=   // tidak sama dengan
// ||   // atau (or)
// &&   // dan (and)
// >    // lebih besar dari
// <    // lebih kecil dari

// Ternary operator (true : false)
$isValid = true;
echo $isValid ? 'user valid' : 'user not valid';
// Output: user valid

$isValid = false;
echo $isValid ? 'user valid' : 'user not valid' . "<br>";
// Output: user not valid

//Null Coalesce Operator
$name = null;
echo $name ??= 'Mike' . "<br>";  
// Output: Mike

//Null Coalesce Assignment
$name ??= 'Mike';
echo $name . "<br>";
//kalau $name null maka akan diisi dengan Mike

$name = 'John';
$name ??= 'Mike';
echo $name . "<br>"; 
// Output: John karena sudah ada isinya

// Null Safe Operator (PHP 8) will return null if one ? is null
$user = null;
echo $user?->profile?->activate();
// Output: null (tidak error)

class Profile {
    public function activate() {
        return "Profile activated!";
    }
}

// Null Safe + Null Coalesce (if null will return 'No user profile')
$user1 = null;
echo $user1?->profile?->activate() ?? 'Not applicable' . "<br>";
// Output: Not applicable

$user2 = new stdClass();
$user2->profile = null;
echo $user2?->profile?->activate() ?? 'Not applicable' . "<br>";
// Output: Not applicable

$user3 = new stdClass();
$user3->profile = new Profile();
echo $user3?->profile?->activate() ?? 'Not applicable' . "<br>";
// Output: Profile activated!

//Spaceship operator return -1 0 1
$names = ['Mike', 'Paul', 'John'];

usort($names, function($a, $b) {
    return $a <=> $b;
});

print_r($names);
//kalau misalnya a lebih kecil dari b maka akan mengembalikan nilai -1
//kalau misalnya a sama dengan b maka akan mengembalikan nilai 0
//kalau misalnya a lebih besar dari b maka akan mengembalikan nilai 1
// Output: Array ( [0] => John [1] => Mike [2] => Paul )

// Return false when convert as boolean
$var = "Hello";
unset($var);

var_dump((bool) ($var ?? null));  // tidak error, hasil bool(false)


// Compare same variable with multiple values
$color = 'yellow';

switch ($color) {
    case 'red':
        echo 'The color is red';
        break;
    case 'yellow':
        echo 'The color is yellow';
        break;
    case 'blue':
        echo 'The color is blue';
        break;
    default:
        echo 'The color is unknown';
}

$color = 'orange';
echo match($color) {
    'red' => 'danger',
    'yellow', 'orange' => 'warning',
    'green' => 'success',
    default => 'Unknown'
};
// Output: warning

// Check if variable declare
$color = [
    'red' => '#ff0000',
    'blue' => '#0000ff'
];

var_dump(isset($color['red']));   // true (karena ada key 'red')
var_dump(isset($color['green'])); // false (tidak ada key 'green')

echo "<h3>Loops and iterations</h3>";
//for loop
for ($i = 0; $i < 20; $i++) {
    echo "i value = " . $i . "\n";
}

//while loop
$number = 1;
while ($number < 10) {
    echo 'value : ' . $number;
    $number += 1;
}

//do while
$number = 1;
do {
    echo 'value : ' . $number ;
    $number += 1;
} while ($number < 10);

// foreach with break / continue exemple
$values = ['one', 'three', 'two'];

foreach ($values as $value) {
    if ($value === 'two') {
        break; // hentikan loop
    } elseif ($value === 'three') {
        continue; // loncati elemen 'three'
    }
    echo $value . PHP_EOL;
}

echo "<h3>Arrays</h3>";

//Array declaration can contain any types
$example = ['Mike', 50.2, true, ['10', '20']];

//Array declaration
$names = ['Mike', 'Peter', 'Shawn', 'John'];
echo $names[0] . "<br>"; // Mike
echo $names[1] . "<br>"; // Peter

// How to access an array in an array
$example = [
    [5, 10, 15],     // index 0
    [2, 4, 6],       // index 1
    [7, 14, 21],     // index 2
    [10, 20, 30]     // index 3
];
echo $example[2][1] . "<br>"; // 14

//add a element to an array
$names = ['John', 'Paul', 'George'];
$names[] = 'Micheal';

print_r($names);

// Array merge
$array1 = [1, 2, 3];
$array2 = [4, 5, 6];

$array3 = array_merge($array1, $array2);

print_r($array3);
//Digunakan untuk menggabungkan dua array atau lebih menjadi satu array baru.

// Merge with spreading operator (also work with associative array)
$array1 = [1, 2, 3];
$array2 = [4, 5, 6];

$array3 = [...$array1, ...$array2];

print_r($array3);

//Array concat with Spread operator
$names = ['Mike', 'Peter', 'Paul'];
$people = ['John', ...$names];

print_r($people);

// Remove element from array
$names = ['Mike', 'Peter', 'Paul'];
unset($names[1]); // hapus index ke-1 (Peter)
print_r($names);
echo "<br>";

//Array to string
$names = ['Mike', 'Shawn', 'John', 'Micheal'];
echo implode(', ', $names);
echo "<br>";

//string to array
$text = "Mike,Shawn,John";
// cara 1: simpan dulu ke array
$names = explode(',', $text);
// tampilkan dengan print_r
print_r($names);
echo "<br>"; // pindah baris kalau di browser
// cara 2: langsung implode lagi supaya bisa di-echo rapi
echo implode(', ', $names);
echo "<br>";

//loop for each array entry
foreach($names as $name) { 
   echo 'Hello ' . $name;
}

// Number of items in a Array
echo count($names);  

// Associative array declaration (key => value):
$person = ['age' => 45, 'genre' => 'men'];
// tampilkan array
print_r($person);
echo "<br>";
// tampilkan value tertentu
echo "Age: " . $person['age'] . "<br>";
echo "Genre: " . $person['genre'] . "<br>";

//Add to ass. array:
// Associative array declaration
$person = ['age' => 45, 'genre' => 'men'];
// Add to ass. array:
$person['name'] = 'Mike';
// tampilkan hasilnya
print_r($person);
echo "<br>";
echo "Name: " . $person['name'] . "<br>";
echo "Age: " . $person['age'] . "<br>";
echo "Genre: " . $person['genre'] . "<br>";
//tambah key baru

//loop ass. array key => value: 
// contoh associative array
$names = [
    'first' => 'Mike',
    'second' => 'Shawn',
    'third' => 'John'
];
// loop ass. array key => value:
foreach ($names as $key => $value) {
    echo $key . ' : ' . $value . "<br>";
}

// Check if a specific key exist
$person = ['age' => 45, 'genre' => 'men'];
echo array_key_exists('age', $person) ? "Key ada<br>" : "Key tidak ada<br>";


// Return keys
$person = ['age' => 45, 'genre' => 'men'];
print_r(array_keys($person));
echo "<br>";

//return values
$person = ['age' => 45, 'genre' => 'men'];
print_r(array_values($person));
echo "<br>";

//Array filter (return a filtered array)
$people = [
    ['name' => 'Mike', 'active' => true],
    ['name' => 'John', 'active' => false],
    ['name' => 'Shawn', 'active' => true]
];

$filteredPeople = array_filter($people, function ($person) {
    return $person['active']; // hanya ambil yang active = true
});
print_r($filteredPeople);
echo "<br>";


// Array map (return transform array):
$people = [
    (object) ['name' => 'Mike', 'active' => true],
    (object) ['name' => 'John', 'active' => false],
    (object) ['name' => 'Shawn', 'active' => true]
];

// Search associative array
$onlyNames = array_map(function($person) {
    return ['name' => $person->name]; 
}, $people);

print_r($onlyNames);
echo "<br>";

$items = [
    ['id' => '100', 'name' => 'product 1'],
    ['id' => '200', 'name' => 'product 2'],
    ['id' => '300', 'name' => 'product 3'],
    ['id' => '400', 'name' => 'product 4'],
];
// search all value in the 'name' column
$found_key = array_search('product 3', array_column($items, 'name'));

echo $found_key . "<br>";


echo "<h3>Functions</h3>";


// function declaration 
function fullName($firstName, $lastName = 'defaultvalue') {
    return "$firstName $lastName";
}
// function call with named parameters (PHP 8+)
echo fullName(firstName: 'Mike', lastName: 'Taylor') . "<br>";
echo fullName(lastName: 'Shawn', firstName: 'John') . "<br>";
echo fullName(firstName: 'Alice') . "<br>";

//function variables params
function name(...$params) {
    return $params[0] . " " . $params[1];
}

echo name('Mike', 'Shawn') . "<br>";

// Closure function
//Route::get('/', function () {
 //   return view('welcome');
//});

// Arrow functions
//Route::get('/', fn () => view('welcome');

// Typed parameter and typed return
function display(string $first, string $last) : string {
    return "$first $last";
}

echo display('Mike', 'Shawn') . "<br>";

// Typed or null
//function display(?string $name) {
    //...
//}

// Union type (or)
//function display(string|int $data) {
 //   return $data;
//}

//echo display("Mike") . "<br>";
//echo display(123) . "<br>";

// Intersection type (and)
//function count_and_interate(Iterator&Countable $value) {
//    ...
//}

// Return any type (mixed)
//function logInfo(string $info) : mixed {
//    ...
//}

// No return (void)
//function logInfo(string $info) : void {
//    ...
//}

echo "<h3>Enumerations</h3>";
// Declaration
class InvoiceStatus {
    const Sent = 'Sent';
    const Paid = 'Paid';
    const Cancelled = 'Cancelled';
}

$status = InvoiceStatus::Paid;
echo $status . "<br>"; // Output: Paid


// Replacement for enum with return value and public function
class InvoiceStatus2 {
    const Sent = 0;
    const Paid = 1;
    const Cancelled = 2;

    public static function text(int $status): string {
        return match ($status) {
            self::Sent => 'Sent',
            self::Paid => 'Paid',
            self::Cancelled => 'Cancelled'
        };
    }
}

// Function using class constants
function getInvoiceStatus(int $status) {
    print(InvoiceStatus2::text($status));
    print($status . "<br>");
}

getInvoiceStatus(InvoiceStatus2::Paid); // Output: Paid1


echo "<h3>files</h3>";

// Get the current dir
$current_dir = __DIR__;

// Check if file exist
if (file_exists('posts/first.txt')) {
    echo "File exists<br>";
} else {
    echo "File does not exist<br>";
}

// Read file content into one variable
//$file = __DIR__ . '/posts/first.txt';

echo "<h3>error</h3>";
//Throw Error
$someCondition = true; // Contoh kondisi

try {
    if ($someCondition) {
        throw new Exception('Data format error');
    }
    echo "No error<br>";
} catch (Exception $e) {
    echo "Caught exception: " . $e->getMessage() . "<br>";
}

//Catch the Error
class Database {
    public function checkData($data) {
        if (empty($data)) {
            throw new Exception("Data is empty");
        }
        return true;
    }
}

$db = new Database(); // inisialisasi object
$data = ''; // contoh data yang bisa menimbulkan exception

try {
    $db->checkData($data);
    echo "Data is valid<br>";
} catch (Exception $e) {
    echo "Caught exception: " . $e->getMessage() . "<br>";
}

echo "<h3>OOP</h3>";
//class declaration
class Person 
{
    public $name;
    public $age;

    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }

    public function info() {
        return $this->name . ", " . $this->age . "<br>";
    }
}

$person = new Person("Mike", 45);
echo $person->info();

// Object instantiation
$person = new Person("Mike", 45); // pastikan constructor menerima 2 parameter
echo $person->info(); 

// class properties and constructor
class Person1
{
    protected $firstName;
    protected $lastName;

    public function __construct($firstName, $lastName) {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
    }

    public function getFullName() {
        return $this->firstName . " " . $this->lastName . "<br>";
    }
}

$person1 = new Person1("Mike", "Taylor");
echo $person1->getFullName(); 

// Constructor Property Promotion (PHP 8)
class Person2 
{
    public function __construct(protected $firstName, protected $lastName) 
    {
    }

    public function getFullName() {
        return $this->firstName . " " . $this->lastName . "<br>";
    }
}

$person2 = new Person2("Mike", "Taylor");
echo $person2->getFullName(); 

// Getter and Setter
class Person3
{
    private $name;

    public function setName($name){
        if(!is_string($name)){
            throw new Exception('$name must be a string!');
        }
        $this->name = $name;
    }

    public function getName(){
        return $this->name;
    }
}

// Readonly-like properties untuk PHP < 8.1
class Personn
{
    private $firstName;
    private $lastName;

    public function __construct($firstName, $lastName) {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
    }

    public function getFullName() {
        return $this->firstName . " " . $this->lastName . "<br>";
    }
}

$person = new Personn("Mike", "Taylor");
echo $person->getFullName(); 

//static constructor
class Personnn 
{
    private $firstName;
    private $lastName;

    public function __construct($firstName, $lastName) {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
    }

    public static function create(...$params) {
        return new self(...$params); // unpack params ke constructor
    }

    public function getFullName() {
        return $this->firstName . " " . $this->lastName . "<br>";
    }
}
$person = Personnn::create('Mike', 'Taylor');
echo $person->getFullName();


// Static Method
class greeting {
  public static function welcome() {
    echo "Hello World!";
  }
}


// Call static method
greetingg::welcome();

// Static method call
class greetingg {
  public static function welcome() {
    echo "Hello World!";
  }

  public function __construct() {
    static::welcome();
  }
}
new greetingg();

// Static constant
// Static constant
class Connection
{
    const MAX_USER = 100;
}

echo Connection::MAX_USER . "<br>"; // Output: 100

// class inheritance
class Customer extends Person
{
    public function name()
    {
        parent::name();
        echo 'Override method';  
    }
}

// self keyword reference current class (not modify by inheritance late binding like static will be)
class Greetinggg
{
    public static function welcome() {
        echo "Hello world<br>";
    }

    public static function greet() {
        self::welcome(); 
    }
}
Greetinggg::greet(); 

// Interface
interface Animal {
  public function makeSound();
}

class Cat implements Animal {
  public function makeSound() {
    echo "Meow";
  }
}
$animal = new Cat();
$animal->makeSound();

//Trait (mix-in)
trait HelloWorld {
    public function sayHello() {
        echo 'Hello World!';
    }
}

class Greetings {
    use HelloWorld;
}
$object = new Greetings();
$object->sayHello();