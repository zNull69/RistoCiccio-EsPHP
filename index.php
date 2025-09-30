<?php

$inviato = false;
$nome = '';
$piatto = '';
$allergie = [];
$ip_cliente = $_SERVER['REMOTE_ADDR'];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inviato = true;
    $nome = isset($_POST['nome']) ? trim($_POST['nome']) : '';
    $piatto = isset($_POST['piatto']) ? trim($_POST['piatto']) : '';
    

    // piccolo sanitize
    $allergie_input = isset($_POST['allergie']) ? $_POST['allergie'] : '';
    $allergie = [];
    
    if (!empty($allergie_input)) {

        $allergie_raw = explode(',', $allergie_input);
        

        foreach ($allergie_raw as $allergia) {
            $allergia_clean = trim($allergia);

            $allergia_clean = preg_replace('/[^a-zA-Z0-9àèéìòùÀÈÉÌÒÙ\s\-]/u', '', $allergia_clean);
            

            if (!empty($allergia_clean)) {
                $allergie[] = ucfirst(strtolower($allergia_clean));
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RistoCiccio</title>
    <link rel="stylesheet" href="assets/CSS/index.css">
</head>
<body>
    <div class="container">
        <?php if (!$inviato): ?>
            <h1>RistoCiccio</h1>
            <p class="subtitle">Il ristorante che si adatta a te (o almeno ci proviamo)</p>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="nome">Il tuo nome</label>
                    <input type="text" id="nome" name="nome" placeholder="BAMBINO, COME TI CHIAMI?">
                </div>

                <div class="form-group">
                    <label for="piatto">Pietanza</label>
                    <input type="text" id="piatto" name="piatto" placeholder="Cosa possiamo prepararti"?>
                </div>

                <div class="form-group">
                    <label for="allergie">Allergie o intolleranze alimentari</label>
                    <input type="text" id="allergie" name="allergie" placeholder="Es: lattosio, glutine, frutta secca, crostacei...">
                    <small style="color: #666; font-size: 0.9em; display: block; margin-top: 5px;">
                        Inserisci le tue allergie separate da una virgola
                    </small>
                </div>

                <button type="submit">Invia comanda</button>
            </form>

        <?php else: ?>
            
            <div class="risultato">
                <h2>Riepilogo comanda</h2>

                <div class="info-box">
                    <h3>Benvenuto!</h3>
                    <p>
                        <?php 
                        if (!empty($nome)) {
                            echo "Caro <strong>$nome</strong>, siamo felici di accoglierti nel nostro ristorante digitale!";
                        } else {
                            echo "Sarà un piacere prepararti qualcosa di speciale.";
                        }
                        ?>
                    </p>
                </div>

                <div class="info-box">
                    <h3>Il tuo ordine</h3>
                    <p>
                        <?php 
                        if (!empty($piatto)) {
                            echo "Hai scelto: <strong>$piatto</strong>. I nostri chef sono già al lavoro per prepararlo secondo le tue esigenze!";
                        } else {
                            echo "Non hai indicato un piatto specifico, ma non preoccuparti! I nostri chef ti sorprenderanno con una specialità della casa.";
                        }
                        ?>
                    </p>
                </div>

                <div class="info-box">
                    <h3>Allergie / intolleranze</h3>
                    <?php if (!empty($allergie)): ?>
                        <p>Abbiamo preso nota delle tue allergie. Escluderemo i seguenti ingredienti:</p>
                        <ul class="allergie-risultato">
                            <?php foreach ($allergie as $allergia): ?>
                                <li><?php echo $allergia; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="no-allergie">Nessuna allergia dichiarata.</p>
                    <?php endif; ?>
                </div>

                <div class="ip-info">
                    <strong>RistoCiccio:</strong> La tua richiesta è arrivata dall'indirizzo <strong><?php echo $ip_cliente; ?></strong>
                    <br>Abbiamo memorizzato le tue preferenze per offrirti la miglior esperienza culinaria possibile!
                </div>

                <form method="GET" action="">
                    <button type="submit" class="reset-button">Nuovo ordine</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>