<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RoadSports - Futbol Canlı Yayınları</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-gray-900 to-blue-900 min-h-screen">
    <!-- Header -->
    <header class="bg-black bg-opacity-50 backdrop-blur-lg sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-futbol text-3xl text-blue-400"></i>
                    <h1 class="text-2xl font-bold text-white">RoadSports</h1>
                </div>
                <nav class="flex items-center space-x-6">
                    <a href="index.php" class="text-white hover:text-blue-400 transition">
                        <i class="fas fa-home mr-2"></i>Ana Sayfa
                    </a>
                    <a href="admin.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
                        <i class="fas fa-cog mr-2"></i>Admin
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="py-12 text-center">
        <div class="container mx-auto px-4">
            <h2 class="text-4xl md:text-6xl font-bold text-white mb-4">
                Canlı Futbol Yayınları
            </h2>
            <p class="text-xl text-gray-300 mb-8">En kaliteli maçları HD olarak izleyin</p>
            <div class="bg-red-500 text-white px-6 py-2 rounded-full inline-flex items-center animate-pulse">
                <i class="fas fa-circle text-sm mr-2"></i>
                CANLI YAYIN
            </div>
        </div>
    </section>

    <!-- Matches Grid -->
    <section class="py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php
                try {
                    $pdo = getConnection();
                    $stmt = $pdo->query("SELECT * FROM channels ORDER BY match_date DESC, match_time DESC");
                    $channels = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    foreach ($channels as $channel):
                ?>
                <div class="match-card bg-gray-800 bg-opacity-50 backdrop-blur-lg rounded-xl overflow-hidden hover:transform hover:scale-105 transition-all duration-300 border border-gray-700">
                    <div class="relative">
                        <img src="<?php echo htmlspecialchars($channel['image_url'] ?: 'https://images.pexels.com/photos/274422/pexels-photo-274422.jpeg'); ?>" 
                             alt="<?php echo htmlspecialchars($channel['name']); ?>"
                             class="w-full h-48 object-cover">
                        
                        <?php if ($channel['status'] === 'live'): ?>
                        <div class="absolute top-4 left-4 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-bold animate-pulse">
                            <i class="fas fa-circle mr-1"></i>CANLI
                        </div>
                        <?php endif; ?>

                        <div class="absolute top-4 right-4 bg-black bg-opacity-70 text-white px-2 py-1 rounded text-sm">
                            <?php echo htmlspecialchars($channel['match_time']); ?>
                        </div>
                    </div>

                    <div class="p-6">
                        <h3 class="text-white text-xl font-bold mb-4"><?php echo htmlspecialchars($channel['name']); ?></h3>
                        
                        <?php if ($channel['team1_name'] && $channel['team2_name']): ?>
                        <div class="flex items-center justify-between mb-4">
                            <div class="text-center">
                                <img src="<?php echo htmlspecialchars($channel['team1_logo']); ?>" 
                                     alt="<?php echo htmlspecialchars($channel['team1_name']); ?>"
                                     class="w-12 h-12 mx-auto mb-2 rounded-full">
                                <p class="text-white text-sm font-semibold"><?php echo htmlspecialchars($channel['team1_name']); ?></p>
                            </div>
                            
                            <div class="text-center">
                                <div class="text-blue-400 font-bold text-2xl">VS</div>
                            </div>
                            
                            <div class="text-center">
                                <img src="<?php echo htmlspecialchars($channel['team2_logo']); ?>" 
                                     alt="<?php echo htmlspecialchars($channel['team2_name']); ?>"
                                     class="w-12 h-12 mx-auto mb-2 rounded-full">
                                <p class="text-white text-sm font-semibold"><?php echo htmlspecialchars($channel['team2_name']); ?></p>
                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="flex items-center justify-between text-gray-400 text-sm mb-4">
                            <span><i class="fas fa-calendar mr-1"></i><?php echo date('d.m.Y', strtotime($channel['match_date'])); ?></span>
                            <span><i class="fas fa-clock mr-1"></i><?php echo htmlspecialchars($channel['match_time']); ?></span>
                        </div>

                        <a href="watch.php?id=<?php echo $channel['id']; ?>" 
                           class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-bold py-3 px-4 rounded-lg transition-all duration-300 flex items-center justify-center">
                            <i class="fas fa-play mr-2"></i>İzlemeye Başla
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <?php if (empty($channels)): ?>
                <div class="col-span-full text-center py-12">
                    <i class="fas fa-tv text-6xl text-gray-600 mb-4"></i>
                    <p class="text-gray-400 text-xl">Henüz yayın bulunmuyor.</p>
                    <a href="admin.php" class="text-blue-400 hover:text-blue-300 mt-2 inline-block">
                        Admin panelinden yayın ekleyebilirsiniz.
                    </a>
                </div>
                <?php endif; ?>
                
                <?php
                } catch (Exception $e) {
                    echo '<div class="col-span-full text-center py-12">';
                    echo '<i class="fas fa-exclamation-triangle text-6xl text-red-500 mb-4"></i>';
                    echo '<p class="text-red-400 text-xl">Veritabanı bağlantı hatası!</p>';
                    echo '<p class="text-gray-400">Lütfen kurulum adımlarını tamamlayın.</p>';
                    echo '<a href="install.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg mt-4 inline-block">Kurulumu Başlat</a>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-black bg-opacity-50 py-8 mt-12">
        <div class="container mx-auto px-4 text-center">
            <div class="flex items-center justify-center mb-4">
                <i class="fas fa-futbol text-2xl text-blue-400 mr-3"></i>
                <span class="text-white text-xl font-bold">RoadSports</span>
            </div>
            <p class="text-gray-400">Premium futbol yayınlarının adresi</p>
        </div>
    </footer>
</body>
</html>