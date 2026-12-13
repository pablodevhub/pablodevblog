
<p>Samba è un'implementazione del protocollo SMB/CIFS che permette di condividere file e 
    cartelle tra sistemi operativi diversi - Linux, Windows e macOS - all'interno della 
    stessa rete locale. Questa guida mostra come installarlo, configurarlo e accedervi 
    da altri dispositivi.</p>

<h2>Installazione</h2>

<p>Su distribuzioni basate su <strong>RHEL/Fedora</strong> (Fedora, Rocky Linux, AlmaLinux, CentOS Stream):</p>

<pre><code>sudo dnf install samba samba-client samba-common -y</code></pre>

<p>Su distribuzioni basate su <strong>Debian/Ubuntu</strong>:</p>

<pre><code>sudo apt install samba samba-client -y</code></pre>

<h2>Configurazione</h2>

<p>Prima di modificare il file di configurazione, è buona pratica crearne un backup:</p>

<pre><code>sudo cp /etc/samba/smb.conf /etc/samba/smb.conf.backup</code></pre>

<p>Apri il file di configurazione:</p>

<pre><code>sudo nano /etc/samba/smb.conf</code></pre>

<p>Aggiungi in fondo al file la definizione della cartella condivisa. L'esempio seguente 
    condivide la home dell'utente <strong>pablo</strong>:</p>

<pre><code>[home]
    path = /home/pablo
    browsable = yes
    read only = no
    writable = yes
    create mask = 0777
    directory mask = 0777
    valid users = pablo
    guest ok = no
    force user = pablo
    force group = pablo</code></pre>

<p>Modifica <strong>pablo</strong> con il nome del tuo utente e <strong>path</strong> con il 
percorso della cartella che vuoi condividere.</p>

<h2>Aggiungere l'utente a Samba</h2>

<p>Samba gestisce le password separatamente dal sistema. Aggiungi il tuo utente con:</p>

<pre><code>sudo smbpasswd -a $USER</code></pre>

<p>Il comando richiederà di impostare una password dedicata per Samba.</p>

<h2>Avvio del servizio e configurazione del firewall</h2>

<p>Avvia il servizio e abilitalo all'avvio automatico:</p>

<pre><code>sudo systemctl restart smb
sudo systemctl enable smb</code></pre>

<p>Apri le porte necessarie nel firewall:</p>

<pre><code>sudo firewall-cmd --permanent --add-service=samba
sudo firewall-cmd --reload</code></pre>

<p>Su sistemi con <strong>ufw</strong> (Ubuntu/Debian), usa invece:</p>

<pre><code>sudo ufw allow samba</code></pre>

<h2>Connettersi alla condivisione da altri dispositivi</h2>

<h3>Windows 11</h3>

<ol>
<li>Apri <strong>Esplora file</strong>.</li>
<li>Nella barra degli indirizzi digita: <code>\\&lt;IP_DEL_SERVER&gt;\home</code></li>
<li>Inserisci le credenziali Samba quando richiesto (utente e password impostati con <code>smbpasswd</code>).</li>
</ol>

<p>Per rendere la connessione permanente, clicca con il tasto destro su 
    <strong>Questo PC</strong> → <strong>Connetti unità di rete</strong>, seleziona una 
    lettera e inserisci il percorso UNC.</p>

<p>Per trovare l'IP del server Linux:</p>

<pre><code>ip a</code></pre>

<h3>Linux - Ubuntu/Debian</h3>

<p>Installa il client Samba se non è già presente:</p>

<pre><code>sudo apt install smbclient cifs-utils -y</code></pre>

<p>Accesso temporaneo tramite terminale:</p>

<pre><code>smbclient //192.168.1.100/home -U pablo</code></pre>

<p>Montaggio permanente - aggiungi questa riga a <code>/etc/fstab</code>:</p>

<pre><code>//192.168.1.100/home  /mnt/samba-home  cifs  credentials=/etc/samba/.smbcredentials,uid=1000,gid=1000,iocharset=utf8  0  0</code></pre>

<p>Crea il file delle credenziali:</p>

<pre><code>sudo nano /etc/samba/.smbcredentials</code></pre>

<pre><code>username=pablo
password=tuapassword</code></pre>

<p>Imposta i permessi corretti:</p>

<pre><code>sudo chmod 600 /etc/samba/.smbcredentials</code></pre>

<p>Crea il punto di mount e monta:</p>

<pre><code>sudo mkdir -p /mnt/samba-home
sudo mount -a</code></pre>

<h3>Linux - RHEL/Fedora</h3>

<p>Installa i pacchetti necessari:</p>

<pre><code>sudo dnf install samba-client cifs-utils -y</code></pre>

<p>La procedura di montaggio è identica a quella Debian/Ubuntu descritta sopra. 
    L'unica differenza riguarda SELinux: se il montaggio fallisce, potrebbe essere 
    necessario abilitare il boolean appropriato:</p>

<pre><code>sudo setsebool -P samba_enable_home_dirs on</code></pre>

<h2>Verifica della configurazione</h2>

<p>Prima di riavviare il servizio, puoi validare la configurazione con:</p>

<pre><code>testparm</code></pre>

<p>Il comando segnala eventuali errori o avvisi nel file <code>smb.conf</code>.</p>

<h2>Riferimento rapido</h2>

<table>
<tr>
<td>Sistema client</td>
<td>Pacchetto richiesto</td>
<td>Comando di accesso</td>
</tr>
<tr>
<td>Windows 11</td>
<td>-</td>
<td><code>\\&lt;IP&gt;\&lt;share&gt;</code> da Esplora file</td>
</tr>
<tr>
<td>Ubuntu/Debian</td>
<td><code>cifs-utils</code></td>
<td><code>mount -t cifs</code> o <code>smbclient</code></td>
</tr>
<tr>
<td>RHEL/Fedora</td>
<td><code>cifs-utils</code></td>
<td><code>mount -t cifs</code> o <code>smbclient</code></td>
</tr>
</table>

<h2>Note finali</h2>

<ul>
<li>Usa sempre password dedicate per Samba, distinte da quelle di sistema.</li>
<li>Limita l'accesso con <code>valid users</code> per evitare condivisioni aperte.</li>
<li>In ambienti con SELinux attivo, verifica i boolean con <code>getsebool -a | grep samba</code>.</li>
</ul>
