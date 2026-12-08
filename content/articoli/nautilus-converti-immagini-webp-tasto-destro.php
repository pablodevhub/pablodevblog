<p>Una voce nel tasto destro di Files (Nautilus) che converte in WebP le immagini selezionate. Su Nautilus basta uno
  script nella cartella dedicata: compare nel sottomenu <strong>Script</strong> quando selezioni file o cartelle. Vale
  per AlmaLinux 10 (provato) e, con gli stessi passaggi, per Debian 13 e Ubuntu 26 (non provati).</p>

<h2>Dipendenze</h2>

<p>Serve <code>cwebp</code>, che accetta in ingresso JPEG, PNG e TIFF, e <code>notify-send</code> per la notifica
  finale.</p>

<table>
  <caption>Pacchetti per famiglia di distribuzioni</caption>
  <thead>
    <tr><th scope="col">Distribuzione</th><th scope="col">Comando</th></tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">Debian 13 / Ubuntu 26</th>
      <td><code>sudo apt install webp libnotify-bin</code></td>
    </tr>
    <tr>
      <th scope="row">AlmaLinux 10</th>
      <td><code>dnf provides cwebp</code>, poi <code>sudo dnf install</code> del pacchetto indicato (di norma
        <code>libwebp-tools</code>, da verificare)</td>
    </tr>
  </tbody>
</table>

<h2>Lo script</h2>

<pre><code>mkdir -p ~/.local/share/nautilus/scripts
nano ~/.local/share/nautilus/scripts/"Converti in WebP"</code></pre>

<pre><code>#!/bin/bash
command -v cwebp &gt;/dev/null || { notify-send "Conversione WebP" "cwebp non trovato"; exit 1; }

n=0
while IFS= read -r f; do
  [ -f "$f" ] || continue
  case "${f,,}" in
    *.jpg|*.jpeg|*.png|*.tif|*.tiff) ;;
    *) continue ;;
  esac
  out="${f%.*}.webp"
  [ -e "$out" ] &amp;&amp; continue
  cwebp -quiet -q 80 "$f" -o "$out" &amp;&amp; n=$((n+1))
done &lt;&lt;&lt; "$NAUTILUS_SCRIPT_SELECTED_FILE_PATHS"

notify-send "Conversione WebP" "Immagini convertite: $n"</code></pre>

<pre><code>chmod +x ~/.local/share/nautilus/scripts/"Converti in WebP"
nautilus -q</code></pre>

<h2>Uso</h2>

<p>Seleziona una o più immagini, poi tasto destro → <strong>Script</strong> → <strong>Converti in WebP</strong>. Il file
  <code>.webp</code> viene creato accanto all'originale, che resta intatto.</p>

<h2>Note</h2>

<ul>
  <li>La qualità è fissata a 80: modifica il valore di <code>-q</code> per cambiarla.</li>
  <li>Se esiste già un <code>.webp</code> con lo stesso nome, il file viene saltato e non sovrascritto.</li>
  <li>Le variabili <code>NAUTILUS_SCRIPT_*</code> contengono i percorsi solo per le posizioni locali: sulle risorse di
    rete lo script non trova nulla.</li>
  <li>Le cartelle selezionate vengono ignorate. Per convertire anche il loro contenuto, sostituisci il ciclo con un
    <code>find</code> sui percorsi selezionati.</li>
  <li>Se la voce non compare, controlla che lo script sia eseguibile e riavvia Nautilus con
    <code>nautilus -q</code>.</li>
</ul>