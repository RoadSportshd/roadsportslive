<?php
include 'config.php';

// Check login
if ($_POST['login']) {
    $password = $_POST['password'];
    
    try {
        $pdo = getConnection();
        $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = 'admin_password'");
        $stmt->execute();
        $stored_password = $stmt->fetchColumn();
        
        if ($password === $stored_password) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_login_time'] = time();
        } else {
            $error = "Hatalı şifre!";
        }
    } catch (Exception $e) {
        $error = "Veritabanı hatası!";
    }
}

// Check session timeout
if (isset($_SESSION['admin_logged_in']) && 
    (time() - $_SESSION['admin_login_time']) > ADMIN_SESSION_TIMEOUT) {
    unset($_SESSION['admin_logged_in']);
    unset($_SESSION['admin_login_time']);
}

// Logout
if ($_GET['logout']) {
    unset($_SESSION['admin_logged_in']);
    header('Location: admin.php');
    exit;
}

// Handle form submissions
if ($_SESSION['admin_logged_in'] && $_POST['action']) {
    try {
        $pdo = getConnection();
        
        if ($_POST['action'] === 'add_channel') {
            $stmt = $pdo->prepare("INSERT INTO channels (name, stream_url, image_url, team1_name, team1_logo, team2_name, team2_logo, match_time, match_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $_POST['name'], $_POST['stream_url'], $_POST['image_url'],
                $_POST['team1_name'], $_POST['team1_logo'], $_POST['team2_name'], $_POST['team2_logo'],
                $_POST['match_time'], $_POST['match_date'], $_POST['status']
            ]);
            $success = "Kanal başarıyla eklendi!";
        }
        
        elseif ($_POST['action'] === 'update_channel') {
            $stmt = $pdo->prepare("UPDATE channels SET name=?, stream_url=?, image_url=?, team1_name=?, team1_logo=?, team2_name=?, team2_logo=?, match_time=?, match_date=?, status=? WHERE id=?");
            $stmt->execute([
                $_POST['name'], $_POST['stream_url'], $_POST['image_url'],
                $_POST['team1_name'], $_POST['team1_logo'], $_POST['team2_name'], $_POST['team2_logo'],
                $_POST['match_time'], $_POST['match_date'], $_POST['status'], $_POST['id']
            ]);
            $success = "Kanal başarıyla güncellendi!";
        }
        
        elseif ($_POST['action'] === 'delete_channel') {
            $stmt = $pdo->prepare("DELETE FROM channels WHERE id = ?");
            $stmt->execute([$_POST['id']]);
            $success = "Kanal başarıyla silindi!";
        }
    } catch (Exception $e) {
        $error = "İşlem sırasında hata oluştu: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - RoadSports</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-gray-900 to-blue-900 min-h-screen">
    <?php if (!$_SESSION['admin_logged_in']): ?>
    <!-- Login Form -->
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="max-w-md w-full bg-gray-800 bg-opacity-50 backdrop-blur-lg rounded-xl p-8 border border-gray-700">
            <div class="text-center mb-8">
                <i class="fas fa-shield-alt text-4xl text-blue-400 mb-4"></i>
                <h1 class="text-3xl font-bold text-white">Admin Paneli</h1>
                <p class="text-gray-400">RoadSports Yönetim</p>
            </div>

            <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <i class="fas fa-exclamation-triangle mr-2"></i><?php echo $error; ?>
            </div>
            <?php endif; ?>

            <form method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        <i class="fas fa-lock mr-2"></i>Admin Şifresi
                    </label>
                    <input type="password" name="password" required
                           class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Şifrenizi girin">
                </div>

                <button type="submit" name="login" value="1"
                        class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-bold py-3 px-4 rounded-md transition duration-200">
                    <i class="fas fa-sign-in-alt mr-2"></i>Giriş Yap
                </button>

                <div class="text-center">
                    <a href="index.php" class="text-blue-400 hover:text-blue-300">
                        <i class="fas fa-arrow-left mr-2"></i>Ana Sayfaya Dön
                    </a>
                </div>
            </form>
        </div>
    </div>
    <?php else: ?>
    <!-- Admin Dashboard -->
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-black bg-opacity-50 backdrop-blur-lg">
            <div class="container mx-auto px-4 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-shield-alt text-3xl text-blue-400"></i>
                        <div>
                            <h1 class="text-2xl font-bold text-white">Admin Panel</h1>
                            <p class="text-gray-400">RoadSports Yönetim</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="index.php" class="text-white hover:text-blue-400 transition">
                            <i class="fas fa-home mr-2"></i>Ana Sayfa
                        </a>
                        <a href="admin.php?logout=1" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition">
                            <i class="fas fa-sign-out-alt mr-2"></i>Çıkış
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <div class="container mx-auto px-4 py-8">
            <?php if ($success): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                <i class="fas fa-check-circle mr-2"></i><?php echo $success; ?>
            </div>
            <?php endif; ?>

            <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <i class="fas fa-exclamation-triangle mr-2"></i><?php echo $error; ?>
            </div>
            <?php endif; ?>

            <!-- Add Channel Form -->
            <div class="bg-gray-800 bg-opacity-50 backdrop-blur-lg rounded-xl p-6 mb-8 border border-gray-700">
                <h2 class="text-2xl font-bold text-white mb-6 flex items-center">
                    <i class="fas fa-plus-circle mr-3 text-green-400"></i>
                    Yeni Kanal Ekle
                </h2>

                <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <input type="hidden" name="action" value="add_channel">
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Kanal Adı *</label>
                        <input type="text" name="name" required
                               class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Örn: Süper Lig Maçı">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Stream URL (M3U8) *</label>
                        <input type="url" name="stream_url" required
                               class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="https://example.com/stream.m3u8">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Kapak Resmi URL</label>
                        <input type="url" name="image_url"
                               class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="https://example.com/image.jpg">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Maç Saati</label>
                        <input type="time" name="match_time"
                               class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">1. Takım Adı</label>
                        <input type="text" name="team1_name"
                               class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Örn: Galatasaray">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">1. Takım Logo URL</label>
                        <input type="url" name="team1_logo"
                               class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="https://example.com/team1-logo.png">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">2. Takım Adı</label>
                        <input type="text" name="team2_name"
                               class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Örn: Fenerbahçe">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">2. Takım Logo URL</label>
                        <input type="url" name="team2_logo"
                               class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="https://example.com/team2-logo.png">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Maç Tarihi</label>
                        <input type="date" name="match_date" value="<?php echo date('Y-m-d'); ?>"
                               class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Durum</label>
                        <select name="status" 
                                class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="scheduled">Yakında</option>
                            <option value="live">Canlı</option>
                            <option value="ended">Bitti</option>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <button type="submit"
                                class="bg-gradient-to-r from-green-600 to-blue-600 hover:from-green-700 hover:to-blue-700 text-white font-bold py-3 px-6 rounded-lg transition-all duration-200">
                            <i class="fas fa-plus mr-2"></i>Kanal Ekle
                        </button>
                    </div>
                </form>
            </div>

            <!-- Existing Channels -->
            <div class="bg-gray-800 bg-opacity-50 backdrop-blur-lg rounded-xl overflow-hidden border border-gray-700">
                <div class="p-6 border-b border-gray-700">
                    <h2 class="text-2xl font-bold text-white flex items-center">
                        <i class="fas fa-list mr-3 text-blue-400"></i>
                        Mevcut Kanallar
                    </h2>
                </div>

                <div class="overflow-x-auto">
                    <?php
                    try {
                        $pdo = getConnection();
                        $stmt = $pdo->query("SELECT * FROM channels ORDER BY id DESC");
                        $channels = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    ?>
                    <table class="w-full">
                        <thead class="bg-gray-700">
                            <tr>
                                <th class="text-left py-3 px-4 text-white">ID</th>
                                <th class="text-left py-3 px-4 text-white">Kanal</th>
                                <th class="text-left py-3 px-4 text-white">Takımlar</th>
                                <th class="text-left py-3 px-4 text-white">Tarih/Saat</th>
                                <th class="text-left py-3 px-4 text-white">Durum</th>
                                <th class="text-left py-3 px-4 text-white">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            <?php foreach ($channels as $channel): ?>
                            <tr class="hover:bg-gray-700 hover:bg-opacity-30">
                                <td class="py-3 px-4 text-gray-300">#<?php echo $channel['id']; ?></td>
                                <td class="py-3 px-4">
                                    <div class="flex items-center space-x-3">
                                        <img src="<?php echo htmlspecialchars($channel['image_url'] ?: 'https://images.pexels.com/photos/274422/pexels-photo-274422.jpeg'); ?>" 
                                             alt="" class="w-12 h-12 rounded-lg object-cover">
                                        <div>
                                            <div class="text-white font-semibold"><?php echo htmlspecialchars($channel['name']); ?></div>
                                            <div class="text-gray-400 text-sm"><?php echo strlen($channel['stream_url']) > 30 ? substr($channel['stream_url'], 0, 30) . '...' : $channel['stream_url']; ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-4 text-gray-300">
                                    <?php if ($channel['team1_name'] && $channel['team2_name']): ?>
                                        <?php echo htmlspecialchars($channel['team1_name']); ?> vs <?php echo htmlspecialchars($channel['team2_name']); ?>
                                    <?php else: ?>
                                        <span class="text-gray-500">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 px-4 text-gray-300">
                                    <div><?php echo date('d.m.Y', strtotime($channel['match_date'])); ?></div>
                                    <div class="text-sm text-gray-400"><?php echo htmlspecialchars($channel['match_time']); ?></div>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-1 rounded-full text-sm font-semibold
                                        <?php echo $channel['status'] === 'live' ? 'bg-red-100 text-red-800' : 
                                                  ($channel['status'] === 'scheduled' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800'); ?>">
                                        <?php echo $channel['status'] === 'live' ? 'CANLI' : 
                                                  ($channel['status'] === 'scheduled' ? 'YAKINDA' : 'BİTTİ'); ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="flex items-center space-x-2">
                                        <button onclick="editChannel(<?php echo htmlspecialchars(json_encode($channel)); ?>)"
                                                class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm transition">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form method="POST" class="inline" onsubmit="return confirm('Bu kanalı silmek istediğinizden emin misiniz?')">
                                            <input type="hidden" name="action" value="delete_channel">
                                            <input type="hidden" name="id" value="<?php echo $channel['id']; ?>">
                                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm transition">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                        <a href="watch.php?id=<?php echo $channel['id']; ?>" target="_blank"
                                           class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm transition">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <?php if (empty($channels)): ?>
                            <tr>
                                <td colspan="6" class="py-8 text-center text-gray-400">
                                    <i class="fas fa-tv text-4xl mb-2"></i>
                                    <div>Henüz kanal eklenmemiş.</div>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    <?php
                    } catch (Exception $e) {
                        echo '<div class="p-8 text-center text-red-400">';
                        echo '<i class="fas fa-exclamation-triangle text-4xl mb-2"></i>';
                        echo '<div>Veritabanı hatası: ' . $e->getMessage() . '</div>';
                        echo '</div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-gray-800 rounded-xl p-6 w-full max-w-4xl max-h-screen overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-white flex items-center">
                    <i class="fas fa-edit mr-3 text-blue-400"></i>
                    Kanal Düzenle
                </h2>
                <button onclick="closeEditModal()" class="text-gray-400 hover:text-white text-2xl">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form id="editForm" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <input type="hidden" name="action" value="update_channel">
                <input type="hidden" id="edit_id" name="id">
                
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Kanal Adı *</label>
                    <input type="text" id="edit_name" name="name" required
                           class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Stream URL (M3U8) *</label>
                    <input type="url" id="edit_stream_url" name="stream_url" required
                           class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Kapak Resmi URL</label>
                    <input type="url" id="edit_image_url" name="image_url"
                           class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Maç Saati</label>
                    <input type="time" id="edit_match_time" name="match_time"
                           class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">1. Takım Adı</label>
                    <input type="text" id="edit_team1_name" name="team1_name"
                           class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">1. Takım Logo URL</label>
                    <input type="url" id="edit_team1_logo" name="team1_logo"
                           class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">2. Takım Adı</label>
                    <input type="text" id="edit_team2_name" name="team2_name"
                           class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">2. Takım Logo URL</label>
                    <input type="url" id="edit_team2_logo" name="team2_logo"
                           class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Maç Tarihi</label>
                    <input type="date" id="edit_match_date" name="match_date"
                           class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Durum</label>
                    <select id="edit_status" name="status" 
                            class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="scheduled">Yakında</option>
                        <option value="live">Canlı</option>
                        <option value="ended">Bitti</option>
                    </select>
                </div>

                <div class="md:col-span-2 flex justify-end space-x-4">
                    <button type="button" onclick="closeEditModal()"
                            class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-3 px-6 rounded-lg transition">
                        <i class="fas fa-times mr-2"></i>İptal
                    </button>
                    <button type="submit"
                            class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-bold py-3 px-6 rounded-lg transition">
                        <i class="fas fa-save mr-2"></i>Güncelle
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function editChannel(channel) {
            document.getElementById('edit_id').value = channel.id;
            document.getElementById('edit_name').value = channel.name;
            document.getElementById('edit_stream_url').value = channel.stream_url;
            document.getElementById('edit_image_url').value = channel.image_url || '';
            document.getElementById('edit_team1_name').value = channel.team1_name || '';
            document.getElementById('edit_team1_logo').value = channel.team1_logo || '';
            document.getElementById('edit_team2_name').value = channel.team2_name || '';
            document.getElementById('edit_team2_logo').value = channel.team2_logo || '';
            document.getElementById('edit_match_time').value = channel.match_time || '';
            document.getElementById('edit_match_date').value = channel.match_date || '';
            document.getElementById('edit_status').value = channel.status;

            document.getElementById('editModal').classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('editModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeEditModal();
            }
        });
    </script>
    <?php endif; ?>
</body>
</html>