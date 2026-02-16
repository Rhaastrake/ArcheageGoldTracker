<?php include 'config.php'; ?>
<!DOCTYPE html>
<html data-bs-theme="auto">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tabella</title>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" defer></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="style.css" />
    <script src="script.js" defer></script>
  </head>
  <body>
    <header>
      <nav class="navbar container">
        <div class="logo"><img src="logo.png" alt=""></div>
        <div class="navbuttons">
          <a href="" class="btn btn-warning">prova1</a>
          <a href="" class="btn btn-warning">prova2</a>
        </div>
        <div class="extrabuttons">
          <a href="" class="btn btn-warning">Extra</a>
          <a href="" class="btn btn-warning">Extra2</a>
        </div>
      </nav>
    </header>

    <main class="container">
      <section id="sezioneLogin" class="shadow-lg p-3 mb-5 bg-body rounded text-center">
        <h2>Accesso Amministratore</h2>
        <input id="campoPasswordLogin" class="form-control w-50 mx-auto" type="password" placeholder="Inserisci password" />
        <button id="btnLogin" class="btn btn-primary mt-2">Accedi</button>
      </section>

      <section id="sezioneModifica" class="shadow-lg p-3 mb-5 bg-body rounded d-none">
        <h2>Gold Tracker</h2>
        <div class="row">
          <div class="col-6">
            <h3>Aggiungi Gold</h3>
            <input id="nome" class="form-control" type="text" placeholder="Nome" />
            <input id="gold" class="form-control" type="number" placeholder="Gold" />
            <button id="btnAggiungi" class="btn btn-success mt-2">Aggiungi</button>
          </div>
          <div class="col-6">
            <h3>Rimuovi Gold (spese)</h3>
            <input id="descrizione" class="form-control" type="text" placeholder="Descrizione spesa" />
            <input id="importo" class="form-control" type="number" placeholder="Importo" />
            <button id="btnRimuovi" class="btn btn-danger mt-2">Rimuovi</button>
          </div>
        </div>
      </section>

      <section id="sezioneTabella" class="shadow-lg p-3 mb-5 bg-body rounded">
        <h2>TABELLA</h2>
        <table class="table table-striped">
          <thead>
            <tr>
              <th>SETTIMANA</th>
              <th>TOT ENTRATE</th>
              <th>TOT USCITE</th>
              <th>ACQUISTI</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </section>

      <section id="sezioneStorico" class="shadow-lg p-3 mb-5 bg-body rounded">
        <h2>Storico Operazioni (max 50)</h2>
        <div id="storico"></div>
      </section>
    </main>
  </body>
</html>
