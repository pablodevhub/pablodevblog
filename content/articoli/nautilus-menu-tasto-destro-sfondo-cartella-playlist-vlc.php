<p>Su GNOME, Files (Nautilus) permette di aggiungere voci personalizzate al menu del tasto destro. Il metodo più noto,
  la cartella degli script, ha però un limite: la voce compare solo se hai selezionato un file o una cartella. Questo
  articolo mostra come ottenere una voce che compare facendo clic destro sullo <strong>spazio vuoto</strong> di una
  cartella, usando come esempio uno strumento che crea una playlist per VLC con tutti i file multimediali della cartella
  corrente e delle sottocartelle.</p>

<p>La procedura è pensata per AlmaLinux 10 (verificata), Debian 13 e Ubuntu 26. Su Debian e Ubuntu non ho potuto
  provarla di persona: dove i dettagli possono cambiare, lo segnalo.</p>

<h2>Il problema: gli script di Nautilus richiedono una selezione</h2>

<p>Mettendo un file eseguibile in <code>~/.local/share/nautilus/scripts/</code>, Nautilus mostra il sottomenu
  <strong>Script</strong> nel tasto destro. Nel nostro caso però il sottomenu compariva solo selezionando un elemento,
  mai con il clic sullo sfondo. Questo funziona bene per azioni su file selezionati, ma non per un'azione del tipo "fai
  qualcosa nella cartella in cui mi trovo".</p>

<p>La soluzione è un'estensione scritta con <strong>nautilus-python</strong>. Le estensioni possono implementare due
  metodi distinti:</p>

<ul>
  <li><code>get_file_items</code>: voci mostrate quando c'è una selezione;</li>
  <li><code>get_background_items</code>: voci mostrate quando si fa clic destro senza selezionare nulla.</li>
</ul>

<h2>1. Installare nautilus-python</h2>

<table>
  <caption>Installazione di nautilus-python per famiglia di distribuzioni</caption>
  <thead>
    <tr><th scope="col">Distribuzione</th><th scope="col">Comando</th></tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">AlmaLinux 10 (famiglia RHEL)</th>
      <td><code>dnf search nautilus-python</code>, poi <code>sudo dnf install</code> del pacchetto trovato</td>
    </tr>
    <tr>
      <th scope="row">Debian 13 / Ubuntu 26</th>
      <td><code>apt search nautilus</code>, poi <code>sudo apt install python3-nautilus</code> (nome atteso, da
        verificare)</td>
    </tr>
  </tbody>
</table>

<p>Su AlmaLinux non so in quale repository (BaseOS, AppStream, CRB, EPEL) si trovi il pacchetto: cercalo prima di
  installarlo. Su Debian e Ubuntu il pacchetto dovrebbe chiamarsi <code>python3-nautilus</code>, ma verifica con
  <code>apt search</code>, perché i nomi possono cambiare tra release.</p>

<p>Per le notifiche usate nell'esempio serve anche il comando <code>notify-send</code>, fornito dal pacchetto
  <code>libnotify-bin</code> su Debian e Ubuntu e da <code>libnotify</code> su AlmaLinux. Se manca, l'estensione
  funziona comunque, ma non mostra la notifica finale.</p>

<h2>2. Creare l'estensione</h2>

<p>Le estensioni dell'utente vanno in una cartella dedicata nella home:</p>

<pre><code>mkdir -p ~/.local/share/nautilus-python/extensions
nano ~/.local/share/nautilus-python/extensions/vlc_playlist.py</code></pre>

<p>Contenuto del file:</p>

<pre><code>import os
import re
import subprocess
import gi
gi.require_version('Nautilus', '4.0')
from gi.repository import Nautilus, GObject

EXT = {'.mkv', '.mp4', '.avi', '.mov', '.wmv', '.flv', '.webm', '.m4v',
       '.mpg', '.mpeg', '.ts', '.m2ts', '.mp3', '.flac', '.ogg', '.opus',
       '.wav', '.m4a', '.aac', '.wma'}


def natural_key(s):
    return [int(t) if t.isdigit() else t.lower() for t in re.split(r'(\d+)', s)]


class VlcPlaylist(GObject.GObject, Nautilus.MenuProvider):
    def _create(self, menu, folder):
        base = folder.get_location().get_path()
        files = []
        for root, _, names in os.walk(base):
            for n in names:
                if os.path.splitext(n)[1].lower() in EXT:
                    files.append(os.path.join(root, n))
        files.sort(key=natural_key)
        out = os.path.join(base, 'playlist.m3u')
        with open(out, 'w', encoding='utf-8') as f:
            f.write('#EXTM3U\n')
            f.write('\n'.join(files) + '\n')
        subprocess.Popen(['notify-send', 'Playlist VLC',
                          f'Creata: {out} ({len(files)} file)'])

    def get_background_items(self, current_folder):
        if current_folder.get_uri_scheme() != 'file':
            return []
        item = Nautilus.MenuItem(name='VlcPlaylist::Create',
                                 label='Crea playlist VLC')
        item.connect('activate', self._create, current_folder)
        return [item]</code></pre>

<h3>Come funziona</h3>

<ul>
  <li><code>get_background_items</code> riceve la cartella corrente e restituisce l'elenco delle voci da mostrare sullo
    sfondo.</li>
  <li>Il controllo su <code>get_uri_scheme()</code> limita la voce alle cartelle locali: sulle risorse di rete montate
    tramite GVFS la voce non compare.</li>
  <li><code>os.walk</code> scende in tutte le sottocartelle e raccoglie i file con le estensioni elencate in
    <code>EXT</code>.</li>
  <li>L'ordinamento è "naturale": <code>ep2</code> viene prima di <code>ep10</code>.</li>
  <li>Il file <code>playlist.m3u</code> contiene percorsi assoluti e viene <strong>sovrascritto</strong> a ogni
    esecuzione.</li>
</ul>

<blockquote><p>Attenzione alla firma del metodo. Con l'API di Nautilus 4 (<code>libnautilus-extension-4</code>) il
  metodo riceve solo la cartella, <code>get_background_items(self, current_folder)</code>. Vecchi esempi per Nautilus 3
  usano <code>get_background_items(self, window, file)</code> e <code>gi.require_version('Nautilus', '3.0')</code>. Se
  copi codice trovato online, controlla per quale versione è scritto.</p></blockquote>

<h2>3. Riavviare Files e provare</h2>

<pre><code>nautilus -q</code></pre>

<p>Riapri Files, entra in una cartella e fai clic destro su uno spazio vuoto: dovresti vedere la voce <strong>Crea
  playlist VLC</strong>. Per aprire la playlist, basta aprire il file <code>playlist.m3u</code> con VLC.</p>

<h2>Se la voce non compare</h2>

<ol>
  <li>Verifica di aver riavviato davvero Nautilus con <code>nautilus -q</code>.</li>
  <li>Avvia Files da terminale con il comando <code>nautilus</code> e guarda se compaiono errori Python all'apertura o
    al clic destro.</li>
  <li>Controlla di aver installato il pacchetto di nautilus-python <strong>per Nautilus 4</strong>, non una versione
    legacy.</li>
  <li>Controlla che il file sia in <code>~/.local/share/nautilus-python/extensions/</code> e abbia estensione
    <code>.py</code>.</li>
  <li>Prova una cartella locale: sulle risorse di rete la voce è nascosta di proposito.</li>
</ol>

<h2>Personalizzazioni</h2>

<ul>
  <li><strong>Altri formati</strong>: modifica l'insieme <code>EXT</code>.</li>
  <li><strong>Ordine alfabetico puro</strong>: sostituisci <code>key=natural_key</code> con
    <code>key=str.lower</code>.</li>
  <li><strong>Altre azioni</strong>: cambia il corpo di <code>_create</code>. Il percorso della cartella corrente è
    sempre in <code>folder.get_location().get_path()</code>.</li>
  <li><strong>Voce anche sulla selezione</strong>: aggiungi un metodo <code>get_file_items</code> nella stessa
    classe.</li>
</ul>

<h2>Pulizia dei metodi alternativi</h2>

<p>Se prima avevi provato con uno script in <code>~/.local/share/nautilus/scripts/</code>, puoi rimuoverlo senza
  problemi, perché l'estensione non ne dipende:</p>

<pre><code>rm ~/.local/share/nautilus/scripts/"Crea playlist VLC"
rmdir ~/.local/share/nautilus/scripts</code></pre>

<p>Il secondo comando fallisce se la cartella contiene ancora altri script, quindi è sicuro. Non rimuovere invece
  nautilus-python né il file <code>vlc_playlist.py</code>, altrimenti la voce sparisce.</p>

<h2>Perché un vecchio menu personalizzato può sparire</h2>

<p>Se avevi già un menu personalizzato che a un certo punto è scomparso, un'ipotesi da verificare è che fosse basato su
  un'estensione nautilus-python e che il pacchetto non sia più installato (per esempio dopo un aggiornamento di versione
  della distribuzione). Controlla anche che l'estensione sia scritta per Nautilus 4: un'estensione per Nautilus 3 non
  viene caricata.</p>