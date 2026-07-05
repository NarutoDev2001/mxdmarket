<?php
/**
 * Formulaire d'upload des images produits
 * Permet de télécharger les images des 3 produits facilement
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$message = '';
$message_type = '';
$uploaded_files = []; 

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['product_images'])) {
    // Vérifier le nombre de fichiers uploadés
    $file_count = count($_FILES['product_images']['name']);
    
    if ($file_count < 6) {
        $message = 'Erreur : Veuillez uploader les 6 images (3 pour chaque des 2 premiers produits, 3 pour le 3ème produit).';
        $message_type = 'error';
    } else {
        $upload_dir = __DIR__ . '/assets/uploads/';
        
        // Noms des fichiers pour chaque produit
        $product_files = [
            // Produit 1: Kinesiology Tape
            ['kinesiology-tape-1.jpg', 'kinesiology-tape-2.jpg', 'kinesiology-tape-3.jpg'],
            // Produit 2: OneBotanic Maca
            ['onebotanic-maca-1.jpg', 'onebotanic-maca-2.jpg', 'onebotanic-maca-3.jpg'],
            // Produit 3: Masque Lifting
            ['masque-lifting-1.jpg', 'masque-lifting-2.jpg', 'masque-lifting-3.jpg']
        ];
        
        $all_uploaded = true;
        $uploaded_count = 0;
        
        for ($i = 0; $i < $file_count; $i++) {
            if ($_FILES['product_images']['error'][$i] === UPLOAD_ERR_OK) {
                $tmp_file = $_FILES['product_images']['tmp_name'][$i];
                $file_ext = strtolower(pathinfo($_FILES['product_images']['name'][$i], PATHINFO_EXTENSION));
                
                // Valider l'extension
                if (!in_array($file_ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
                    $message .= "Fichier $i : Extension non autorisée (utilisez jpg, png, webp ou gif)<br>";
                    $all_uploaded = false;
                    continue;
                }
                
                // Déterminer le nom de destination
                $product_index = floor($i / 3);
                $image_index = $i % 3;
                
                if ($product_index < 3) {
                    $destination_name = $product_files[$product_index][$image_index];
                    $destination = $upload_dir . str_replace('.jpg', '.' . $file_ext, $destination_name);
                    
                    if (move_uploaded_file($tmp_file, $destination)) {
                        $uploaded_files[] = $destination_name;
                        $uploaded_count++;
                    } else {
                        $message .= "Erreur lors du téléchargement du fichier $i<br>";
                        $all_uploaded = false;
                    }
                }
            } else {
                $message .= "Fichier $i : Erreur lors du téléchargement (code erreur: {$_FILES['product_images']['error'][$i]})<br>";
                $all_uploaded = false;
            }
        }
        
        if ($all_uploaded && $uploaded_count === 6) {
            $message = '✓ Les 6 images ont été uploadées avec succès ! Les produits sont maintenant prêts à être affichés.';
            $message_type = 'success';
        } else {
            $message = ($message ? $message : '') . "Avertissement : Seulement $uploaded_count/6 images ont été uploadées avec succès.";
            $message_type = $uploaded_count > 0 ? 'warning' : 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Images Produits</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
            max-width: 800px;
            width: 100%;
        }
        
        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }
        
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        .message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 30px;
            display: none;
        }
        
        .message.show {
            display: block;
        }
        
        .message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .message.warning {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .info-box {
            background: #f0f4ff;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin-bottom: 25px;
            border-radius: 4px;
        }
        
        .info-box h3 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 14px;
        }
        
        .info-box ul {
            margin-left: 20px;
            font-size: 13px;
            color: #555;
            line-height: 1.8;
        }
        
        .upload-area {
            border: 2px dashed #667eea;
            border-radius: 8px;
            padding: 40px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f9f9ff;
            position: relative;
            overflow: hidden;
        }
        
        .upload-area:hover {
            border-color: #764ba2;
            background: #f3f0ff;
        }
        
        .upload-area.dragover {
            border-color: #764ba2;
            background: #ede7ff;
        }
        
        .upload-area input {
            display: none;
        }
        
        .upload-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }
        
        .upload-text {
            color: #333;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .upload-subtext {
            color: #999;
            font-size: 13px;
        }
        
        .selected-files {
            margin-top: 20px;
            padding: 15px;
            background: #f5f5f5;
            border-radius: 8px;
            display: none;
        }
        
        .selected-files.show {
            display: block;
        }
        
        .file-item {
            padding: 8px;
            background: white;
            margin: 5px 0;
            border-radius: 4px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
        }
        
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        
        button {
            flex: 1;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-upload {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-upload:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        
        .btn-upload:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }
        
        .btn-reset {
            background: #e0e0e0;
            color: #333;
        }
        
        .btn-reset:hover {
            background: #d0d0d0;
        }
        
        .product-list {
            margin-top: 30px;
            padding-top: 30px;
            border-top: 2px solid #f0f0f0;
        }
        
        .product-list h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 16px;
        }
        
        .product-item {
            padding: 12px;
            background: #f9f9f9;
            border-radius: 6px;
            margin-bottom: 10px;
            font-size: 13px;
            color: #666;
            border-left: 3px solid #667eea;
            padding-left: 15px;
        }
        
        .product-item strong {
            color: #333;
        }
        
        @media (max-width: 600px) {
            .container {
                padding: 25px;
            }
            
            h1 {
                font-size: 22px;
            }
            
            .upload-area {
                padding: 25px;
            }
            
            .button-group {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📸 Upload Images Produits</h1>
        <p class="subtitle">Téléchargez les 6 images pour les 3 nouveaux produits</p>
        
        <?php if ($message): ?>
        <div class="message show <?php echo $message_type; ?>">
            <?php echo $message; ?>
        </div>
        <?php endif; ?>
        
        <div class="info-box">
            <h3>ℹ️ Instructions d'upload</h3>
            <ul>
                <li><strong>Produit 1 - Kinesiology Tape Sportstape :</strong> Téléchargez 3 images</li>
                <li><strong>Produit 2 - OneBotanic Maca :</strong> Téléchargez 3 images</li>
                <li><strong>Produit 3 - Masque Lifting :</strong> Téléchargez 3 images</li>
                <li><strong>Total :</strong> 6 images (jpg, png, webp ou gif)</li>
                <li><strong>Ordre important :</strong> Téléchargez les images dans l'ordre (images produit 1, puis produit 2, puis produit 3)</li>
            </ul>
        </div>
        
        <form id="uploadForm" method="POST" enctype="multipart/form-data">
            <div class="upload-area" id="uploadArea">
                <div class="upload-icon">📁</div>
                <div class="upload-text">Cliquez ou glissez les images ici</div>
                <div class="upload-subtext">ou sélectionnez les fichiers depuis votre ordinateur</div>
                <input type="file" name="product_images" id="fileInput" multiple accept="image/*" required>
            </div>
            
            <div class="selected-files" id="selectedFiles">
                <div style="margin-bottom: 10px; font-weight: 600; color: #333;">Fichiers sélectionnés :</div>
                <div id="fileList"></div>
            </div>
            
            <div class="button-group">
                <button type="submit" class="btn-upload" id="uploadBtn">Uploader les images</button>
                <button type="reset" class="btn-reset" id="resetBtn">Réinitialiser</button>
            </div>
        </form>
        
        <div class="product-list">
            <h3>📦 Produits à uploader</h3>
            <div class="product-item">
                <strong>1. Kinesiology Tape Sportstape - 5 cm × 5 m</strong><br>
                Prix: <span style="color: #e74c3c;">2500 FCFA</span> (au lieu de 5000 FCFA)
            </div>
            <div class="product-item">
                <strong>2. OneBotanic Maca 1500 mg - Black, Red & Yellow</strong><br>
                Prix: <span style="color: #e74c3c;">12000 FCFA</span> (au lieu de 20000 FCFA)
            </div>
            <div class="product-item">
                <strong>3. Masque Lifting Affineur Visage - Rose</strong><br>
                Prix: <span style="color: #e74c3c;">3000 FCFA</span> (au lieu de 6000 FCFA)
            </div>
        </div>
    </div>
    
    <script>
        const uploadArea = document.getElementById('uploadArea');
        const fileInput = document.getElementById('fileInput');
        const selectedFiles = document.getElementById('selectedFiles');
        const fileList = document.getElementById('fileList');
        const uploadBtn = document.getElementById('uploadBtn');
        
        uploadArea.addEventListener('click', () => fileInput.click());
        
        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });
        
        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('dragover');
        });
        
        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            fileInput.files = e.dataTransfer.files;
            updateFileList();
        });
        
        fileInput.addEventListener('change', updateFileList);
        
        function updateFileList() {
            const files = fileInput.files;
            fileList.innerHTML = '';
            
            if (files.length > 0) {
                selectedFiles.classList.add('show');
                Array.from(files).forEach((file, index) => {
                    const fileItem = document.createElement('div');
                    fileItem.className = 'file-item';
                    fileItem.innerHTML = `
                        <span>${index + 1}. ${file.name}</span>
                        <span style="color: #999;">${(file.size / 1024 / 1024).toFixed(2)} MB</span>
                    `;
                    fileList.appendChild(fileItem);
                });
                
                uploadBtn.textContent = `Uploader ${files.length} image${files.length > 1 ? 's' : ''}`;
            } else {
                selectedFiles.classList.remove('show');
                uploadBtn.textContent = 'Uploader les images';
            }
        }
    </script>
</body>
</html>
