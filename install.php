<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RoadSports - Kurulum</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-900 to-purple-800 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-md mx-auto bg-white rounded-lg shadow-2xl p-8">
            <div class="text-center mb-8">
                <i class="fas fa-futbol text-4xl text-blue-600 mb-4"></i>
                <h1 class="text-3xl font-bold text-gray-800">RoadSports</h1>
                <p class="text-gray-600">Kurulum Sihirbazı</p>
            </div>

            <?php
            if ($_POST['install']) {
                $host = $_POST['db_host'];
                $dbname = $_POST['db_name'];
                $username = $_POST['db_user'];
                $password = $_POST['db_pass'];

                try {
                    // Test database connection
                    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
                    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                    // Create database
                    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                    $pdo->exec("USE `$dbname`");

                    // Read and execute SQL file
                    $sql = file_get_contents('database.sql');
                    $sql = str_replace('CREATE DATABASE IF NOT EXISTS roadsports', "CREATE DATABASE IF NOT EXISTS `$dbname`", $sql);
                    $sql = str_replace('USE roadsports', "USE `$dbname`", $sql);
                    
                    $statements = explode(';', $sql);
                    foreach ($statements as $statement) {
                        $statement = trim($statement);
                        if (!empty($statement)) {
                            $pdo->exec($statement);
                        }
                    }

                    // Create config file
                    $config = "<?php\n";
                    $config .= "define('DB_HOST', '$host');\n";
                    $config .= "define('DB_NAME', '$dbname');\n";
                    $config .= "define('DB_USER', '$username');\n";
                    $config .= "define('DB_PASS', '$password');\n\n";
                    $config .= "define('SITE_URL', 'http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']) . "');\n";
                    $config .= "define('ADMIN_SESSION_TIMEOUT', 3600);\n\n";
                    $config .= "function getConnection() {\n";
                    $config .= "    try {\n";
                    $config .= "        \$pdo = new PDO(\"mysql:host=\" . DB_HOST . \";dbname=\" . DB_NAME . \";charset=utf8mb4\", DB_USER, DB_PASS);\n";
                    $config .= "        \$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);\n";
                    $config .= "        return \$pdo;\n";
                    $config .= "    } catch(PDOException \$e) {\n";
                    $config .= "        die(\"Connection failed: \" . \$e->getMessage());\n";
                    $config .= "    }\n";
                    $config .= "}\n\n";
                    $config .= "session_start();\n";
                    $config .= "?>";

                    file_put_contents('config.php', $config);

                    echo '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            <i class="fas fa-check-circle mr-2"></i>
                            Kurulum başarıyla tamamlandı!
                          </div>';
                    echo '<div class="text-center">
                            <a href="index.php" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                <i class="fas fa-home mr-2"></i>Ana Sayfaya Git
                            </a>
                          </div>';
                } catch (Exception $e) {
                    echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            Hata: ' . $e->getMessage() . '
                          </div>';
                }
            } else {
            ?>
            
            <form method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-server mr-2"></i>MySQL Sunucu
                    </label>
                    <input type="text" name="db_host" value="localhost" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-database mr-2"></i>Veritabanı Adı
                    </label>
                    <input type="text" name="db_name" value="roadsports" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-user mr-2"></i>Kullanıcı Adı
                    </label>
                    <input type="text" name="db_user" value="root" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-lock mr-2"></i>Şifre
                    </label>
                    <input type="password" name="db_pass" placeholder="MySQL şifreniz"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <button type="submit" name="install" value="1"
                        class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-bold py-3 px-4 rounded-md transition duration-200">
                    <i class="fas fa-cog mr-2"></i>Kurulumu Başlat
                </button>
            </form>

            <?php } ?>
        </div>
    </div>
</body>
</html>