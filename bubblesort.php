<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bubble Sort</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #333;
            margin-top: 0;
        }
        label {
            display: block;
            margin: 15px 0 5px;
            font-weight: bold;
            color: #555;
        }
        input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 20px;
        }
        button:hover {
            background-color: #45a049;
        }
        .result {
            margin-top: 30px;
            padding: 20px;
            background-color: #f9f9f9;
            border-left: 4px solid #4CAF50;
            border-radius: 4px;
        }
        .result p {
            margin: 10px 0;
            color: #333;
        }
        .result strong {
            color: #4CAF50;
        }
        .hint {
            font-size: 14px;
            color: #777;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Bubble Sort Algorithm</h2>
        
        <form method="POST">
            <label>Enter Numbers (comma-separated):</label>
            <input type="text" name="numbers" placeholder="e.g., 9, 2, 7, 4, 3" required 
                   value="<?php echo isset($_POST['numbers']) ? htmlspecialchars($_POST['numbers']) : ''; ?>">
            <p class="hint">Enter numbers separated by commas</p>
            
            <label>Sort Order:</label>
            <select name="order">
                <option value="asc" <?php echo (isset($_POST['order']) && $_POST['order'] == 'asc') ? 'selected' : ''; ?>>
                    Ascending (Low to High)
                </option>
                <option value="desc" <?php echo (isset($_POST['order']) && $_POST['order'] == 'desc') ? 'selected' : ''; ?>>
                    Descending (High to Low)
                </option>
            </select>
            
            <button type="submit">Sort Array</button>
        </form>

        <?php
        // this is the Bubble Sort Function
        function bubbleSort($arr, $order) {
            $n = count($arr);
            $swaps = 0;
            
            // Outer loop for each pass
            for ($i = 0; $i < $n - 1; $i++) {
                // Inner loop for comparisons
                for ($j = 0; $j < $n - $i - 1; $j++) {
                    $shouldSwap = false;
                    
                    // Check if swap is needed based on order
                    if ($order == "asc") {
                        if ($arr[$j] > $arr[$j + 1]) {
                            $shouldSwap = true;
                        }
                    } else { // on descending order ni sha
                        if ($arr[$j] < $arr[$j + 1]) {
                            $shouldSwap = true;
                        }
                    }
                    
                    // this is to perform swap if needed
                    if ($shouldSwap) {
                        $temp = $arr[$j];
                        $arr[$j] = $arr[$j + 1];
                        $arr[$j + 1] = $temp;
                        $swaps++;
                    }
                }
            }
            
            return ['sorted' => $arr, 'swaps' => $swaps];
        }

        // Process form submission
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Get user input
            $input = $_POST['numbers'];
            $order = $_POST['order'];
            
            // Convert string to array of integers
            $numbers = array_map('intval', array_map('trim', explode(',', $input)));
            
            // to store original array
            $original = $numbers;
            
            // to sort the array
            $result = bubbleSort($numbers, $order);
            $sorted = $result['sorted'];
            $swaps = $result['swaps'];
            
            // to display results
            echo '<div class="result">';
            echo '<p><strong>Original Array:</strong> [' . implode(', ', $original) . ']</p>';
            echo '<p><strong>Sorted (' . $order . '):</strong> [' . implode(', ', $sorted) . ']</p>';
            echo '<p><strong>Total Swaps:</strong> ' . $swaps . '</p>';
            echo '</div>';
        }
        ?>
    </div>
</body>
</html>