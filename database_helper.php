<?php

/**
 * Connects to the SQLite database and executes a given SQL query.
 *
 * @param string $sql The SQL query to execute.
 * @return array An array containing the query results or an error message.
 */
function queryDatabase($sql) {
    $dbFile = __DIR__ . '/chatbot_database.sqlite';
    $response = ['success' => false, 'data' => [], 'error' => ''];

    try {
        // Check if the database file exists, create if not
        if (!file_exists($dbFile)) {
            $touch = touch($dbFile);
            if (!$touch) {
                $response['error'] = 'Failed to create the database file.';
                return $response;
            }
        }

        // Connect to the database
        $pdo = new PDO('sqlite:' . $dbFile);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Prepare and execute the statement
        $stmt = $pdo->prepare($sql);
        $stmt->execute();

        // Fetch results
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $response['success'] = true;
        $response['data'] = $results;

    } catch (PDOException $e) {
        $response['error'] = 'Database Error: ' . $e->getMessage();
    } catch (Exception $e) {
        $response['error'] = 'General Error: ' . $e->getMessage();
    }

    return $response;
}

/**
 * Formats the database query results into a simple string for the AI.
 *
 * @param array $results The array of results from the database.
 * @return string A plain text representation of the results.
 */
function formatDbResults($results) {
    if (empty($results)) {
        return 'The query returned no results.';
    }

    $output = '';
    // Create header row
    $headers = array_keys($results[0]);
    $output .= implode(' | ', $headers) . "\n";
    $output .= str_repeat('-', count($headers) * 10) . "\n";

    // Create data rows
    foreach ($results as $row) {
        $output .= implode(' | ', array_values($row)) . "\n";
    }

    return $output;
}
?>
