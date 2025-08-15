<?php
include 'config.php';

$channel_id = $_GET['id'] ?? 0;

try {
    $pdo = getConnection();
    $stmt = $pdo->prepare("SELECT * FROM channels WHERE id = ?");
    $stmt->execute([$channel_id]);
    $channel = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$channel) {
        header('Location: index.php');
        exit;
    }
} catch (Exception $e) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($channel['name']); ?> - RoadSports</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://vjs.zencdn.net/8.0.4/video-js.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-gray-900 to-blue-900 min-h-screen">
    <!-- Header -->
    <header class="bg-black bg-opacity-50 backdrop-blur-lg sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <a href="index.php" class="flex items-center space-x-3 text-white hover:text-blue-400 transition">
                        <i class="fas fa-futbol text-3xl text-blue-400"></i>
                        <h1 class="text-2xl font-bold">RoadSports</h1>
                    </a>
                </div>
                <nav class="flex items-center space-x-6">
                    <a href="index.php" class="text-white hover:text-blue-400 transition">
                        <i class="fas fa-arrow-left mr-2"></i>Geri Dön
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <div class="container mx-auto px-4 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Video Player -->
            <div class="lg:col-span-3">
                <div class="bg-gray-800 bg-opacity-50 backdrop-blur-lg rounded-xl overflow-hidden border border-gray-700">
                    <div class="relative">
                        <video
                            id="player"
                            class="video-js vjs-default-skin w-full"
                            data-setup="{}"
                            controls
                            preload="auto"
                            width="100%"
                            height="400"
                            poster="<?php echo htmlspecialchars($channel['image_url']); ?>">
                            <source src="<?php echo htmlspecialchars($channel['stream_url']); ?>" type="application/x-mpegURL">
                            <p class="vjs-no-js">
                                Video oynatıcısı etkinleştirmek için 
                                <a href="https://videojs.com/html5-video-support/" target="_blank">JavaScript'i etkinleştirin</a>
                            </p>
                        </video>

                        <?php if ($channel['status'] === 'live'): ?>
                        <div class="absolute top-4 left-4 bg-red-500 text-white px-4 py-2 rounded-full font-bold animate-pulse z-10">
                            <i class="fas fa-circle mr-2"></i>CANLI YAYIN
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="p-6">
                        <h1 class="text-2xl md:text-3xl font-bold text-white mb-4">
                            <?php echo htmlspecialchars($channel['name']); ?>
                        </h1>

                        <div class="flex flex-wrap items-center gap-4 text-gray-300">
                            <span class="flex items-center">
                                <i class="fas fa-calendar mr-2 text-blue-400"></i>
                                <?php echo date('d.m.Y', strtotime($channel['match_date'])); ?>
                            </span>
                            <span class="flex items-center">
                                <i class="fas fa-clock mr-2 text-blue-400"></i>
                                <?php echo htmlspecialchars($channel['match_time']); ?>
                            </span>
                            <span class="flex items-center">
                                <i class="fas fa-eye mr-2 text-blue-400"></i>
                                HD Kalite
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Match Info -->
                <?php if ($channel['team1_name'] && $channel['team2_name']): ?>
                <div class="mt-6 bg-gray-800 bg-opacity-50 backdrop-blur-lg rounded-xl p-6 border border-gray-700">
                    <h2 class="text-xl font-bold text-white mb-4 flex items-center">
                        <i class="fas fa-trophy mr-2 text-yellow-500"></i>
                        Maç Bilgileri
                    </h2>
                    
                    <div class="flex items-center justify-center space-x-8">
                        <div class="text-center">
                            <img src="<?php echo htmlspecialchars($channel['team1_logo']); ?>" 
                                 alt="<?php echo htmlspecialchars($channel['team1_name']); ?>"
                                 class="w-20 h-20 mx-auto mb-3 rounded-full border-2 border-blue-400">
                            <h3 class="text-white text-lg font-bold"><?php echo htmlspecialchars($channel['team1_name']); ?></h3>
                        </div>
                        
                        <div class="text-center">
                            <div class="text-blue-400 font-bold text-4xl mb-2">VS</div>
                            <div class="text-gray-400 text-sm"><?php echo htmlspecialchars($channel['match_time']); ?></div>
                        </div>
                        
                        <div class="text-center">
                            <img src="<?php echo htmlspecialchars($channel['team2_logo']); ?>" 
                                 alt="<?php echo htmlspecialchars($channel['team2_name']); ?>"
                                 class="w-20 h-20 mx-auto mb-3 rounded-full border-2 border-purple-400">
                            <h3 class="text-white text-lg font-bold"><?php echo htmlspecialchars($channel['team2_name']); ?></h3>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-gray-800 bg-opacity-50 backdrop-blur-lg rounded-xl p-6 border border-gray-700">
                    <h2 class="text-xl font-bold text-white mb-4 flex items-center">
                        <i class="fas fa-list mr-2 text-blue-400"></i>
                        Diğer Yayınlar
                    </h2>

                    <div class="space-y-4">
                        <?php
                        try {
                            $stmt = $pdo->prepare("SELECT * FROM channels WHERE id != ? ORDER BY status DESC, match_date DESC LIMIT 5");
                            $stmt->execute([$channel_id]);
                            $other_channels = $stmt->fetchAll(PDO::FETCH_ASSOC);

                            foreach ($other_channels as $other):
                        ?>
                        <a href="watch.php?id=<?php echo $other['id']; ?>" 
                           class="block bg-gray-700 bg-opacity-50 hover:bg-opacity-80 rounded-lg p-3 transition-all">
                            <div class="flex items-center space-x-3">
                                <img src="<?php echo htmlspecialchars($other['image_url'] ?: 'https://images.pexels.com/photos/274422/pexels-photo-274422.jpeg'); ?>" 
                                     alt="<?php echo htmlspecialchars($other['name']); ?>"
                                     class="w-12 h-12 rounded-lg object-cover">
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-white font-semibold text-sm truncate">
                                        <?php echo htmlspecialchars($other['name']); ?>
                                    </h3>
                                    <div class="flex items-center justify-between text-xs text-gray-400">
                                        <span><?php echo htmlspecialchars($other['match_time']); ?></span>
                                        <?php if ($other['status'] === 'live'): ?>
                                        <span class="text-red-400">
                                            <i class="fas fa-circle mr-1"></i>CANLI
                                        </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Stats -->
                <div class="mt-6 bg-gray-800 bg-opacity-50 backdrop-blur-lg rounded-xl p-6 border border-gray-700">
                    <h2 class="text-xl font-bold text-white mb-4 flex items-center">
                        <i class="fas fa-chart-line mr-2 text-green-400"></i>
                        İstatistikler
                    </h2>
                    
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400">Kalite:</span>
                            <span class="text-green-400 font-bold">HD</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400">Durum:</span>
                            <span class="text-<?php echo $channel['status'] === 'live' ? 'red' : 'yellow'; ?>-400 font-bold">
                                <?php echo $channel['status'] === 'live' ? 'CANLI' : 'YAKINDA'; ?>
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400">Format:</span>
                            <span class="text-blue-400 font-bold">M3U8</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://vjs.zencdn.net/8.0.4/video.min.js"></script>
    <script>
        // Initialize Video.js player
        const player = videojs('player', {
            fluid: true,
            responsive: true,
            playbackRates: [0.5, 1, 1.25, 1.5, 2],
            controls: true,
            preload: 'auto'
        });

        // Custom styling for video player
        player.ready(function() {
            this.addClass('vjs-custom-skin');
        });

        // Error handling
        player.on('error', function() {
            console.log('Video player error occurred');
        });
    </script>
</body>
</html>