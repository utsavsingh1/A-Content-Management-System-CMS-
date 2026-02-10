<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Text to Speech - Dynamic</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        h1 { text-align: center; color: #667eea; margin-bottom: 30px; }
        .input-section {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        textarea {
            width: 100%;
            min-height: 150px;
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 10px;
            font-size: 16px;
        }
        .controls { display: flex; gap: 15px; margin-top: 20px; flex-wrap: wrap; }
        select { flex: 1; padding: 12px; border: 2px solid #ddd; border-radius: 8px; }
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            color: white;
        }
        .btn-speak { background: #28a745; }
        .btn-save { background: #667eea; }
        .history-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
        }
        .history-actions button {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-right: 10px;
        }
        .btn-play { background: #28a745; color: white; }
        .btn-delete { background: #dc3545; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔊 Text to Speech Converter</h1>
        
        <div class="input-section">
            <form method="POST">
                <textarea name="text" id="textInput" placeholder="Enter text here..." required></textarea>
                <div class="controls">
                    <select id="voiceSelect"></select>
                    <button type="button" class="btn btn-speak" onclick="speakText()">🎤 Speak</button>
                    <button type="submit" name="save" class="btn btn-save">💾 Save to Database</button>
                </div>
            </form>
        </div>

        <div class="history-section">
            <h2>📚 Database History</h2>
            <div id="historyList">
                <?php
                include 'tts_config.php';
                $result = $pdo->query("SELECT * FROM tts_history ORDER BY created_at DESC");
                while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                    echo "<div class='history-item'>";
                    echo "<p><strong>" . htmlspecialchars(substr($row['text'], 0, 100)) . "</strong></p>";
                    echo "<p>📅 " . $row['created_at'] . "</p>";
                    echo "<div class='history-actions'>";
                    echo "<button class='btn-play' onclick='playText(\"" . htmlspecialchars($row['text']) . "\")'>▶️ Play</button>";
                    echo "<a href='?delete=" . $row['id'] . "'><button class='btn-delete'>🗑️ Delete</button></a>";
                    echo "</div></div>";
                }
                ?>
            </div>
        </div>
    </div>

    <script>
        let synth = window.speechSynthesis;
        let voices = [];

        function loadVoices() {
            voices = synth.getVoices();
            const voiceSelect = document.getElementById('voiceSelect');
            voices.forEach((voice, index) => {
                const option = document.createElement('option');
                option.value = index;
                option.textContent = voice.name;
                voiceSelect.appendChild(option);
            });
        }

        synth.onvoiceschanged = loadVoices;
        loadVoices();

        function speakText() {
            const text = document.getElementById('textInput').value;
            if (!text) return;
            const utterance = new SpeechSynthesisUtterance(text);
            utterance.voice = voices[document.getElementById('voiceSelect').value];
            synth.speak(utterance);
        }

        function playText(text) {
            const utterance = new SpeechSynthesisUtterance(text);
            synth.speak(utterance);
        }
    </script>
</body>
</html>

<?php
if(isset($_POST['save'])) {
    include 'tts_config.php';
    $text = $_POST['text'];
    $stmt = $pdo->prepare("INSERT INTO tts_history (text) VALUES (?)");
    $stmt->execute([$text]);
    header('Location: text-to-speech-dynamic.php');
    exit;
}

if(isset($_GET['delete'])) {
    include 'tts_config.php';
    $stmt = $pdo->prepare("DELETE FROM tts_history WHERE id=?");
    $stmt->execute([$_GET['delete']]);
    header('Location: text-to-speech-dynamic.php');
    exit;
}
?>
