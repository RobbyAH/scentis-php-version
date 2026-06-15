<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deteksi Admin</title>
    <style>
        body {
            font-family: sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f4f4f4;
            margin: 0;
            text-align: center;
        }
        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        p {
            font-size: 1.2em;
            margin-bottom: 20px;
        }
        .buttons button {
            padding: 10px 20px;
            margin: 0 10px;
            font-size: 1em;
            cursor: pointer;
            border: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        #yesButton {
            background-color: #4CAF50;
            color: white;
        }
        #yesButton:hover {
            background-color: #45a049;
        }
        #noButton {
            background-color: #f44336;
            color: white;
        }
        #noButton:hover {
            background-color: #da190b;
        }
    </style>
</head>
<body>
    <div class="container">
        <p>Kami mendeteksi dari IP Address anda, anda adalah admin dari website ini. Ingin pergi ke page dashboard admin?</p>
        <div class="buttons">
            <button id="yesButton" onclick="redirectToAdmin()">Iya</button>
            <button id="noButton" onclick="stayOnPage()">Tidak</button>
        </div>
    </div>

    <script>
        function redirectToAdmin() {
            window.location.href = '/rumah-sakit/LoginAdmin2.php';
            alert('Anda akan diarahkan ke halaman dashboard admin.');
        }

        function stayOnPage() {
            window.location.href = '/rumah-sakit/index.php';
            alert('Anda tetap di halaman ini.');
        }
    </script>
</body>
</html>