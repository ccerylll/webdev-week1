<?php

function mergeAndSort($nums1, $m, $nums2, $n) {
    // Ambil elemen valid dari nums1
    $nums1Valid = array_slice($nums1, 0, $m);
    // Merge dengan nums2
    $merged = array_merge($nums1Valid, $nums2);
    // Sort hasil merge
    sort($merged);
    return $merged;
}

// Example 1
$nums1 = [1,3.5,0,0,0];
$nums2 = [2,4,6];
$m = count($nums1); // termasuk placeholder
$n = count($nums2);

echo "Example 1 : <br>";
echo "Number Array 1 : [" . implode(",", $nums1) . "]<br>";
echo "Number Array 2 : [" . implode(",", $nums2) . "]<br>";

$nums1 = mergeAndSort($nums1, $m, $nums2, $n);
echo "Output : [" . implode(",", $nums1) . "]<br><br>";

// Example 2
$nums1 = [1];
$nums2 = [];
$m = 1;
$n = 0;

echo "Example 2 : <br>";
echo "Number Array 1 : [" . implode(",", $nums1) . "]<br>";
echo "Number Array 2 : [" . implode(",", $nums2) . "]<br>";

$nums1 = mergeAndSort($nums1, $m, $nums2, $n);
echo "Output : [" . implode(",", $nums1) . "]<br><br>";

// Example 3
$nums1 = [0]; // placeholder
$nums2 = [1];
$m = 0;
$n = 1;

echo "Example 3 : <br>";
echo "Number Array 1 : [" . implode(",", array_slice($nums1, 0, $m)) . "]<br>";
echo "Number Array 2 : [" . implode(",", $nums2) . "]<br>";

$nums1 = mergeAndSort($nums1, $m, $nums2, $n);
echo "Output : [" . implode(",", $nums1) . "]<br>";

?>
