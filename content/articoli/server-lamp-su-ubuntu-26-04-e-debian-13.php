<p>Guida aggiornata a <strong>Ubuntu 26.04 LTS (Resolute)</strong> e <strong>Debian 13 (Trixie)</strong>. I comandi sono
per Bash su una nuova installazione; le alternative di repository vanno scelte, non eseguite tutte in sequenza. Ultima
revisione: 18 ottobre 2026.</p>

<h2>Comandi di base e configurazione iniziale</h2>

<p>Questa guida assume che Linux (Ubuntu o Debian) sia disponibile come macchina remota (attraverso servizi come digital
oceans, oppure aruba cloud) oppure che giri come macchina virtuale (VMware).</p>

<p>Nel caso di una macchina locale la modalità di rete utilizzata è <strong>NAT</strong>, con macchina host Windows
11.</p>

<p>La guida è compatibile anche se usi linux su Virtualbox, l'unica differenza è come fare il port forwarding</p>

<h3>Port Forwarding</h3>

<p>Recuperare l'ip della macchina virtuale. Dal terminale della VM Linux eseguire il comando <code>ip a</code>. 
    Nel mio caso l'ip della macchina è <code>192.168.86.128</code></p>

<p>Dalla interfaccia di VMware accedi alla voce di menu <code>Edit / Virtual Network Editor</code></p>

<p>Clicca sul pulsante <strong>Change Settings</strong></p>

<figure class="article-image">
    <a href="../../assets/00009/01.webp">
        <img src="../../assets/00009/01.webp" width="616" height="563" loading="lazy" alt="">
    </a>
</figure>

<p>Clicca sulla riga <strong>VMnet8</strong> e poi su <strong>NAT settings</strong></p>

<figure class="article-image">
    <a href="../../assets/00009/02.jpg">
        <img src="../../assets/00009/02.jpg" width="809" height="688" loading="lazy" alt="">
    </a>
</figure>

<p>Cliccare sul tasto <strong>Add</strong> e impostare la regole seguendo come da immagine, modificando dove serve</p>

<figure class="article-image">
    <a href="../../assets/00009/03.jpg">
        <img src="../../assets/00009/03.jpg" width="386" height="245" loading="lazy" alt="">
    </a>
</figure>

<p>L'immagine precedente imposta la regola per accedere alla macchina con ssh. Per accedere alla macchina posso usare il
comando seguente, sostituendo il nome utente reale</p>

<pre><code>ssh nomeutente@localhost -p 34522</code></pre>

<h3>Utente locale</h3>

<p>Su alcune distribuzioni Debian vi è solamente l'utente di root. In questo caso creare l'utente locale e assegnali i
permessi per eseguire sudo</p>

<pre><code># comandi eseguiti come root
apt update &amp;&amp; apt install sudo

adduser &lt;nomeutente&gt;
usermod -aG sudo &lt;nomeutente&gt;</code></pre>

<h3>VMWare Tools</h3>

<p>Nel caso di VMWare è possibile installare i tools eseguendo i seguenti comandi</p>

<pre><code>sudo apt install open-vm-tools
# Solo se la VM ha un desktop grafico:
sudo apt install open-vm-tools-desktop</code></pre>

<p>Per controllare la versione dei tools installati</p>

<pre><code>vmware-toolbox-cmd -v</code></pre>

<p>Per rendere effettive le modifiche riavviare la macchina</p>

<pre><code>sudo reboot</code></pre>

<h3>Comandi di sistema essenziali</h3>

<p>Ecco i comandi che userai di più nella gestione quotidiana</p>

<pre><code># Aggiornare il sistema
sudo apt update
sudo apt upgrade

# Riavviare / spegnere
sudo reboot
sudo poweroff

# Informazioni sul sistema
uname -a
cat /etc/os-release
hostnamectl

# Gestione servizi (systemd)
sudo systemctl start   [servizio]
sudo systemctl stop    [servizio]
sudo systemctl restart [servizio]
sudo systemctl enable  [servizio]   # avvio automatico al boot
sudo systemctl disable [servizio]
sudo systemctl status  [servizio]

# Monitoraggio processi e risorse
top
htop          # più leggibile, installa con: sudo apt install htop
df -h         # spazio disco
free -h       # memoria RAM</code></pre>

<p>Di seguito ti propongo una serie di programmi base di utilità generale</p>

<pre><code>sudo apt install wget curl nano zip unzip htop dos2unix 7zip ca-certificates

# per installare python
sudo apt install python3 python3-pip python3-venv

# per montare file system ntfs
sudo apt install ntfs-3g</code></pre>

<h3>Impostare il timezone</h3>

<p>Verifica che il tuo timezone sia corretto, e nel caso correggilo con i seguenti comandi</p>

<pre><code># Verificare
timedatectl

# Elencare i timezone disponibili (filtrando per Europa)
sudo timedatectl list-timezones | grep Europe

# Impostare Roma
sudo timedatectl set-timezone Europe/Rome</code></pre>

<h3>Gestione pacchetti con APT</h3>

<p>apt è il gestore di pacchetti di Ubuntu/Debian. Richiede privilegi di root sudo.</p>

<pre><code># Prima di installare o cercare pacchetti, aggiorna l'indice locale
sudo apt update

# per installare un programma
sudo apt install nome-pacchetto

# Per rimuove il pacchetto ma lascia i file di configurazione
sudo apt remove nome-pacchetto

# Per rimuove tutto, inclusa la configurazione:
sudo apt purge nome-pacchetto

# Dopo la rimozione, pulisce le dipendenze orfane:
sudo apt autoremove

# Per vedere tutti i pacchetti installati:
sudo apt list --installed

# Per filtrare per nome:
sudo apt list --installed | grep nome

# Per cercare un pacchetto nei repository
sudo apt search nome-pacchetto

# Per ottenere info di un pacchetto non ancora installato (dai repository):
sudo apt show nome-pacchetto

# Per ottenere info di un pacchetto già installato:
sudo dpkg -s nome-pacchetto</code></pre>
<h2>Firewall (ufw)</h2>

<p>ufw (Uncomplicated Firewall) è il strumento semplificato di gestione del firewall Linux incluso in Ubuntu. Su Debian
potrebbe non essere preinstallato.</p>

<pre><code># Verificare se ufw è installato
which ufw

# se non è installato lo puoi installare con
sudo apt install ufw

# per vedere lo stato del firewall
sudo ufw status
sudo ufw status verbose
sudo ufw status numbered

# Prima di abilitare UFW da remoto, consentire la porta SSH del guest
sudo ufw allow 22/tcp
sudo ufw enable
# Per disabilitarlo:
sudo ufw disable

# l'impostazione di default è blocca tutto il traffico in entrata, permetti tutto in uscita:
sudo ufw default deny incoming
sudo ufw default allow outgoing

# per permettere connessioni in entrata posso usare diverse strategie
# posso usare il nome servizio
sudo ufw allow ssh
sudo ufw allow http
sudo ufw allow https

# posso usare il numero porta, oppure porta e protoollo
sudo ufw allow 22
sudo ufw allow 8080
sudo ufw allow 443/tcp
sudo ufw allow 53/udp

# per bloccare connessioni
sudo ufw deny 23
sudo ufw deny http
sudo ufw deny 8080/tcp

# per rimuovere una regola
sudo ufw delete allow 8080
sudo ufw delete allow http
sudo ufw delete deny 23

# In alternativa, elenca le regole numerate e rimuovi per numero:
sudo ufw status numbered
sudo ufw delete 3

# Per fare reset (rimuove tutte le regole)
sudo ufw reset</code></pre>
<h2>Macchina Oracle cloud "Always free"</h2>

<p>Tutorial utile a 
    <a href="https://docs.oracle.com/en-us/iaas/Content/developer/apache-on-oracle-linux/01-summary.htm">questa
    pagina</a></p>

<h3>Tenere attiva istanza Oracle con stress-ng</h3>

<p>Il job seguente genera carico artificiale: non garantisce che Oracle mantenga l’istanza. I criteri di recupero
dipendono da forma, CPU, rete e, per A1, memoria; consulta le condizioni Oracle collegate sotto.</p>


<p>Le risorse che non vengono utilizzate a sufficienza possono essere ritirate da Oracle. 
    Vedere di più a 
    <a href="https://docs.oracle.com/en-us/iaas/Content/FreeTier/freetier_topic-Always_Free_Resources.htm">questa
    pagina</a>.</p>

<p>Per evitare ciò possiamo usare l'utility <code>stress-ng</code> e schedularla di notte di modo che 
    la nostra istanza continui a funzionare nel tempo. Per prima cosa procediamo a installare l'utility</p>

<pre><code>sudo apt install stress-ng</code></pre>

<p>Dopodichè il comando che esegue è il seguente</p>

<pre><code>stress-ng -c $(nproc) -t 5000 -l 22</code></pre>

<p>dove</p>

<ol>
<li>-c grep -c ^processor /proc/cpuinfo recupera il numero di CPU</li>
<li>-t 5000 è il numero di secondi impiegato dal job, poco meno di 1h e mezza</li>
<li>-l 22 indica la percentuale stress</li>
</ol>

<p>Per far girare questo applicativo ogni giorno aggiungere il seguente comando a cronjob</p>

<pre><code>sudo crontab -e

# strees ng per macchine oracle
00 05 * * * /usr/bin/stress-ng -c $(nproc) -t 5000 -l 22</code></pre>

<h3>Aprire porte 80 e 443 su interfaccia oracle</h3>

<p>Se usi una macchina virtuale "Always Free" creata su Oracle Cloud assicurati di avere 
    le porte 443 e 80 aperte. Per fare ciò segui questi screenshot.</p>

<p>Entra dentro la sezione "Networking" della macchina. Nella sezione "Attached VNICs" 
    clicca sul link che porta alla tua subnet</p>

<figure class="article-image">
    <a href="../../assets/00009/oracle-cloud-04.webp">
        <img src="../../assets/00009/oracle-cloud-04.webp" width="1406" height="415" loading="lazy" alt="">
    </a>
</figure>

<p>Vai nel tab "Security" e infine clicca sulla riga relativa alla security list</p>

<figure class="article-image">
    <a href="../../assets/00009/05.webp">
        <img src="../../assets/00009/05.webp" width="1417" height="534" loading="lazy" alt="">
    </a>
</figure>

<p>Naviga nel tab "Security rules" e infine aggiungi le regole per le porte 80 e 443 se non esistono</p>

<figure class="article-image">
    <a href="../../assets/00009/06.webp">
        <img src="../../assets/00009/06.webp" width="1403" height="682" loading="lazy" alt="">
    </a>
</figure>

<figure class="article-image">
    <a href="../../assets/00009/07.webp">
        <img src="../../assets/00009/07.webp" width="1305" height="422" loading="lazy" alt="">
    </a>
</figure>


<h3>Aperture porte Su macchina vm</h3>
<p>Per aprire la porta lato oracle cloud fare riferimento alla guida di almalinux/rocky linux</p>
<p>Ecco i comandi da lanciare con iptables</p>

<pre><code>sudo apt install iptables-persistent
sudo iptables -I INPUT -p tcp --dport 80 -m state --state NEW -j ACCEPT
sudo iptables -I INPUT -p tcp --dport 443 -m state --state NEW -j ACCEPT
sudo netfilter-persistent save</code></pre>

<p>Per verificare le regole inserite</p>

<pre><code>sudo iptables -L INPUT -n -v --line-numbers</code></pre>

<p>Verifica che le regole siano state salvate su file controllando l'output di</p>
<pre><code>sudo grep -E "80|443" /etc/iptables/rules.v4</code></pre>

<p>Per rimuovere le regole inserite usare i seguenti comandi</p>

<pre><code>sudo iptables -D INPUT -p tcp --dport 80 -m state --state NEW -j ACCEPT
sudo iptables -D INPUT -p tcp --dport 443 -m state --state NEW -j ACCEPT</code></pre>

<p>Per testare se le porte sono aperte usare un tool come <a href="https://www.yougetsignal.com/tools/open-ports">port
checker</a>. Prima
di effettuare il controllo eseguire un server web locale</p>

<pre><code># per la porta 80
sudo python3 -m http.server 80

# per la porta 443
sudo python3 -c "import socket; s=socket.socket(); s.bind(('0.0.0.0',443)); s.listen(1); s.accept()"</code></pre>


<h3>Aggiungere Swap</h3>

<p>La procedura seguente vale per un nuovo file su ext4/XFS, senza sovrascrivere uno swap esistente. Controlla prima
<code>swapon --show</code>, <code>findmnt -no FSTYPE /</code> e lo spazio libero. Su Fedora Workstation con Btrfs e swap
zram già attivo non usare questa sequenza: un eventuale swapfile Btrfs richiede una procedura dedicata.</p>


<p>Se con il comando <code>free -h</code> oppure <code>swapon --show</code> lo spazio di swap è 0 ti consiglio di 
    impostare lo spazio di swap. Per fare ciò crea prima il file di swap e imposta i permessi corretti.</p>

<pre><code>sudo dd if=/dev/zero of=/swapfile bs=1M count=2048 status=progress
sudo chmod 600 /swapfile</code></pre>

<p>Dopodichè formatta il file come swap, e attiva lo swap</p>

<pre><code>sudo mkswap /swapfile
sudo swapon /swapfile</code></pre>

<p>Verifica che vi sia 2GB eseguendo il comando <code>free -h</code>. Per rendere lo swap permanente 
    aggiungi la seguente voce in <code>/etc/fstab</code></p>

<pre><code>echo '/swapfile none swap sw 0 0' | sudo tee -a /etc/fstab</code></pre>

<p>Ora settiamo quanto il kernel deve usare lo swap, impostando lo swappiness</p>

<pre><code># Imposta subito (senza riavvio)
sudo sysctl vm.swappiness=10

# Rendi permanente
echo 'vm.swappiness=10' | sudo tee /etc/sysctl.d/99-swappiness.conf
sudo sysctl --system</code></pre>

<p>Verifica con il seguente comando, dovrebbe restituire 10</p>

<pre><code>cat /proc/sys/vm/swappiness</code></pre>
<h2>SSH con autenticazione a chiave</h2>

<h3>Macchina remota cloud</h3>

<p>L'autenticazione con chiave SSH è più sicura della password. Generi una coppia di chiavi sul tuo PC, 
    copi la chiave pubblica sul server, e da quel momento ti connetti senza digitare la password.</p>

<p>Genera la coppia di chiavi (sul tuo PC)</p>

<pre><code># Sul tuo computer locale (Windows PowerShell / macOS / Linux)
ssh-keygen -t ed25519 -C 'mio-server-ubuntu'

# Ti chiede dove salvare (default: ~/.ssh/id_ed25519)
# e una passphrase opzionale (consigliata)

# Verrà creata:
#   ~/.ssh/id_ed25519       (chiave privata - non condividere mai!)
#   ~/.ssh/id_ed25519.pub   (chiave pubblica - questa va sul server)</code></pre>

<p>Installa sul server openssh</p>

<pre><code>sudo apt install openssh-client openssh-server
sudo systemctl start ssh &amp;&amp; sudo systemctl enable ssh</code></pre>

<p>Copiare la chiave pubblica sul server</p>

<pre><code># Metodo 1: ssh-copy-id (Linux/macOS)
ssh-copy-id -i ~/.ssh/id_ed25519.pub utente@ip-server

# Metodo 2: manuale (se ssh-copy-id non è disponibile)
# Sul server, crea la cartella .ssh e il file authorized_keys
mkdir -p ~/.ssh
chmod 700 ~/.ssh
nano ~/.ssh/authorized_keys
# Incolla il contenuto del file id_ed25519.pub
chmod 600 ~/.ssh/authorized_keys</code></pre>

<p>Configura SSH sul server soltanto dopo aver verificato l’accesso con chiave in una seconda sessione. Nelle immagini
cloud controlla anche i file in <code>/etc/ssh/sshd_config.d/</code>, che possono già impostare questi valori.</p>


<pre><code>sudo nano /etc/ssh/sshd_config

# Valori consigliati:
PubkeyAuthentication yes
AuthorizedKeysFile .ssh/authorized_keys
PasswordAuthentication no    # disabilita login con password
KbdInteractiveAuthentication no
PermitRootLogin no           # blocca login diretto come root

# Riavviare il servizio
sudo /usr/sbin/sshd -t &amp;&amp; sudo systemctl restart ssh

# Aprire la porta SSH nel firewall (se non già aperta)
sudo ufw allow ssh
sudo ufw enable
sudo ufw status</code></pre>

<p>Crea il file config SSH locale (sul tuo PC). Il file <code>~/.ssh/config</code> ti permette di definire alias e 
    impostazioni per ogni server, evitando di digitare ogni volta ip, utente e chiave.</p>

<pre><code>nano ~/.ssh/config</code></pre>

<pre><code>Host ubuntu-cloud
    HostName 192.168.1.100
    User mario
    IdentityFile ~/.ssh/id_ed25519
    Port 22

Host debian-prod
    HostName 10.0.0.50
    User deploy
    IdentityFile ~/.ssh/id_ed25519_prod</code></pre>

<p>Aggiusta i permessi</p>

<pre><code>chmod 600 ~/.ssh/config</code></pre>

<p>Con questo file puoi connetterti semplicemente con <code>ssh ubuntu-cloud</code></p>

<h3>Macchina locale VMWare</h3>

<p>Con VMware in modalità NAT e il port forwarding configurato, non ti connetti direttamente 
    all'IP della VM ma all'IP dell'host Windows sulla porta mappata.</p>

<p>Nel mio caso specifico ho fatto port forwarding della porta <strong>34522</strong> dell'host, 
sulla porta <strong>22</strong> del guest. Quindi per collegarmi alla macchina posso fare come segue</p>

<pre><code># Da PowerShell o terminale Windows
ssh mario@127.0.0.1 -p 34522

# Da un altro PC: 192.168.1.10 è l’IP LAN dell’host Windows, non della VM
ssh mario@192.168.1.10 -p 34522</code></pre>

<p>Se vuoi semplificare il comando, aggiungi una voce al file <code>~/.ssh/config</code> sul 
tuo PC Windows (<code>C:\Users\mario\.ssh\config</code>):</p>

<pre><code>Host ubuntu-dev
    HostName 127.0.0.1
    User mario
    Port 34522</code></pre>

<p>Da quel momento ti basta:</p>

<pre><code>ssh ubuntu-dev</code></pre>
<h2>Fail2ban</h2>

<p>Proteggiamo SSH leggendo il journal systemd. Su Enterprise Linux abilita prima EPEL; su Fedora 44 non serve. La porta
è quella di SSH nel guest (normalmente 22), anche se il NAT espone 34522 sull’host.</p>

<pre><code>sudo apt update
sudo apt install fail2ban iptables python3-systemd</code></pre>

<p>Crea <code>/etc/fail2ban/jail.local</code> con il contenuto seguente:</p>

<pre><code>[DEFAULT]
backend = systemd
banaction = iptables-multiport

[sshd]
enabled = true
port = 22
filter = sshd
maxretry = 5
findtime = 600
bantime = 3600</code></pre>

<pre><code>sudo fail2ban-client -t
sudo systemctl enable --now fail2ban
# Dopo una modifica:
sudo systemctl restart fail2ban
sudo fail2ban-client status
sudo fail2ban-client status sshd</code></pre>

<h3>Verifica firewall (solo se il ban non funziona)</h3>

<pre><code>sudo fail2ban-client set sshd banip 192.0.2.123
sudo fail2ban-client status sshd
sudo iptables -L -n | grep f2b
sudo fail2ban-client set sshd unbanip 192.0.2.123
sudo journalctl -u fail2ban -n 50 --no-pager</code></pre>
<h2>Git con GitHub e Bitbucket</h2>

<p>Installazione e configurazione base</p>

<pre><code>sudo apt install git openssh-client

# Configurazione globale
git config --global user.name 'NomeCognome'
git config --global user.email 'nome@esempio.it'

# Verificare
git config --list</code></pre>

<p>Crea la cartella <code>~/.ssh</code> se non esiste</p>

<pre><code>mkdir -p ~/.ssh
chmod 700 ~/.ssh</code></pre>

<p>Autenticazione con chiave SSH: Sia GitHub che Bitbucket supportano l'autenticazione tramite chiave SSH. Il processo è
lo stesso per entrambi.</p>

<pre><code># Generare una chiave dedicata per GitHub
ssh-keygen -t ed25519 -C 'mario@esempio.it' -f ~/.ssh/id_github

# Generare una chiave dedicata per Bitbucket
ssh-keygen -t ed25519 -C 'mario@esempio.it' -f ~/.ssh/id_bitbucket

# Aggiungere le chiavi all'agente SSH
eval "$(ssh-agent -s)"
ssh-add ~/.ssh/id_github
ssh-add ~/.ssh/id_bitbucket

# Visualizzare la chiave pubblica da copiare su GitHub/Bitbucket
cat ~/.ssh/id_github.pub
cat ~/.ssh/id_bitbucket.pub</code></pre>

<p>Copia il contenuto di ogni .pub nelle rispettive impostazioni SSH del tuo account:</p>

<ul>
<li>GitHub → Settings → SSH Keys</li>
<li>Bitbucket → Personal settings → SSH keys</li>
</ul>

<p>File config SSH per Git</p>

<pre><code># Aggiungere a ~/.ssh/config

Host github.com
    HostName github.com
    User git
    IdentityFile ~/.ssh/id_github
    IdentitiesOnly yes

Host bitbucket.org
    HostName bitbucket.org
    User git
    IdentityFile ~/.ssh/id_bitbucket
    IdentitiesOnly yes</code></pre>

<p>Testa la connessione con</p>

<pre><code>ssh -T git@github.com
ssh -T git@bitbucket.org</code></pre>
<h2>Cartelle condivise (VMware Shared Folders e Samba)</h2>

<h3>VMWare cartella condivisa</h3>

<p>Come prima cosa impostare la cartella da condividere con VMware</p>

<figure class="article-image">
    <a href="../../assets/00009/04.webp">
        <img src="../../assets/00009/04.webp" width="769" height="446" loading="lazy" alt="">
    </a>
</figure>

<p>Supponiamo di montare la cartella condivisa <code>d</code>. Crea la cartella dentro <code>/mnt</code></p>

<pre><code>sudo mkdir -p /mnt/d
sudo chown $USER:$USER /mnt/d</code></pre>

<p>Per montare la cartella host sulla cartella <code>/mnt/d</code> di linux lanciare il seguente comando da
terminale</p>

<pre><code>sudo vmhgfs-fuse .host:/d /mnt/d -o allow_other,uid=$(id -u),gid=$(id -g)</code></pre>

<p>Oppure puoi montare tutto dentro la cartella <code>/mnt</code></p>

<pre><code>sudo vmhgfs-fuse .host:/ /mnt/ -o allow_other -o uid=1000</code></pre>

<p>Per scoprire le cartelle condivise .host:/ dentro usare</p>

<pre><code>vmware-hgfsclient</code></pre>

<p>Per montare all’avvio, aggiungi la seguente riga in <code>/etc/fstab</code>. Sostituisci <code>d</code> con il nome
della share e <code>1000</code> con UID e GID ottenuti con <code>id -u</code> e <code>id -g</code>.</p>


<pre><code># Use shared folders between VMWare guest and host
.host:/d    /mnt/d    fuse.vmhgfs-fuse    defaults,nofail,allow_other,uid=1000,gid=1000    0    0</code></pre>

<h3>Samba – condivisione cartelle con Windows</h3>

<p>Samba permette di esporre cartelle Linux come share di rete accessibili da Windows. L'utente Samba avrà lo stesso
nome dell'utente Linux (mario), con una password Samba separata.</p>

<p>Dato che uso NAT sulla macchina virtuale devo fare il port forwarding di una porta della macchina windows sulla
macchina linux</p>

<pre><code>esempio 34545 -&gt; 445</code></pre>

<p>Procedo con l’installazione di Samba. L’opzione Windows <code>/TCPPORT</code> richiede Windows 11 24H2 o successivo;
sulle versioni precedenti usa l’IP della VM raggiungibile dall’host sulla porta standard 445. Vedi la <a
href="https://learn.microsoft.com/en-us/windows-server/storage/file-server/smb-ports?tabs=powershell">documentazione
Microsoft</a>.</p>


<pre><code># Installare Samba
sudo apt install samba samba-common-bin

# Aprire il firewall
sudo ufw allow samba</code></pre>

<p>Configura la share nel file <code>smb.conf</code>:</p>

<pre><code>sudo cp /etc/samba/smb.conf /etc/samba/smb.conf.bak

sudo nano /etc/samba/smb.conf

[home-mario]
    comment = USB Shared Drive
    path = /mnt/d
    browseable = yes
    read only = no
    writable = yes
    create mask = 0777
    directory mask = 0777
    valid users = mario
    guest ok = no
    force user = mario
    force group = mario</code></pre>

<p>Ora aggiungo la password all'utente samba</p>

<pre><code>sudo smbpasswd -a mario

# Riavviare Samba
sudo systemctl restart smbd nmbd</code></pre>

<p>Da Windows, apri Esplora File e digita nella barra degli indirizzi <code>\\ip-del-server</code>. 
    Dato però che ho mappato la porta <code>34545</code> (host) sulla macchina <code>445</code> (linux) posso attaccare 
    una directory di rete temporanea a windows specificando la porta di connessione.</p>

<pre><code>net use T: \\127.0.0.1\home-mario   /TCPPORT:34545 /user:mario

# per togliere la cartella di rete
NET USE T: /DELETE</code></pre>

<p>Inserisci come credenziali mario e la password impostata con smbpasswd. Poiché mario è proprietario della propria
home, 
    avrà già pieno accesso in lettura e scrittura senza bisogno di modificare permessi.</p>
<h2>Stack LAMP</h2>


<h3>Apache</h3>

<p>Installiamo Apache (httpd) e lo configuriamo per supportare WordPress, Laravel e phpMyAdmin.</p>

<p>Procediamo con l'installazione</p>

<pre><code># Installazione
sudo apt install apache2 brotli

# Abilitare e avviare
sudo systemctl enable --now apache2</code></pre>

<p>Il file di configurazione di apache è <code>/etc/apache2/apache2.conf</code></p>

<p>Inseriamo ServerName "localhost" sotto ServerRoot</p>

<pre><code>sudo sed -i '/^#ServerRoot "\/etc\/apache2"/a ServerName localhost' /etc/apache2/apache2.conf</code></pre>

<p>Inserisci <code>index.php</code> dentro file dir.conf</p>

<pre><code>sudo sed -i 's/^DirectoryIndex.*/DirectoryIndex index.php index.html index.cgi index.pl index.xhtml index.htm/' /etc/apache2/mods-enabled/dir.conf</code></pre>

<p>Nel file <code>/etc/apache2/apache2.conf</code> Assicurati di avere la direttiva come segue</p>

<pre><code>sudo nano /etc/apache2/apache2.conf

&lt;Directory /var/www/&gt;
        ....
	AllowOverride All
        ....
&lt;/Directory&gt;</code></pre>

<p>Nel caso tu volessi utilizzare una porta diversa dalla 80 procedi a modificare il file
<code>/etc/apache2/ports.conf</code></p>

<pre><code>sudo nano /etc/apache2/ports.conf

# Sostituisci la direttiva Listen esistente, per esempio:
Listen 8080</code></pre>

<p>Se attivo il firewall attiviare http e https</p>

<pre><code># se devo aprire una porta specifica
sudo ufw allow 8080

# se le porte sono quelle classiche 80/443
sudo ufw allow 'Apache Full'

# ricarico firewall
sudo ufw reload</code></pre>

<p>Per rendere raggiungibile la directory <code>/var/www/html</code> modifichiamo il file
<code>000-default.conf</code></p>

<pre><code>sudo nano /etc/apache2/sites-available/000-default.conf

# se utilizzi una porta diversa dalla 80 modificare la porta
&lt;VirtualHost *:80&gt;

# aggiungere queste direttive
ServerName localhost
&lt;Directory "/var/www/html"&gt;
    Options -Indexes +FollowSymLinks
    AllowOverride All
    Require all granted
&lt;/Directory&gt;</code></pre>

<p>Abilitiamo e disabilitiamo alcuni moduli apache</p>

<pre><code># Su una nuova installazione senza mod_php; se presente, disabilita prima il modulo phpX.Y
sudo a2dismod mpm_prefork
sudo a2enmod mpm_event headers http2 deflate brotli expires proxy_fcgi setenvif rewrite</code></pre>

<p>Testiamo la configurazione e riavviamo apache</p>

<pre><code>sudo apachectl configtest
sudo systemctl restart apache2</code></pre>

<p>Prima di abilitare un nuovo sito crea la DocumentRoot, per esempio <code>sudo mkdir -p /var/www/miosito.com</code>
(oppure <code>/var/www/miosito</code> se usi quel nome). In locale aggiungi il dominio al file hosts di Windows,
puntandolo all’host per NAT o all’IP del guest per accesso diretto. La porta nel VirtualHost deve coincidere con la
porta in ascolto nel guest, non necessariamente con quella esposta sull’host.</p>

<p>Per ogni sito crea un file di configurazione separato in <code>/etc/apache2/sites-available</code></p>

<pre><code>sudo nano /etc/apache2/sites-available/miosito.com.conf

# Se usi una porta diversa, sostituisci 80 anche nella direttiva Listen
&lt;VirtualHost *:80&gt;
    ServerName miosito.com
    DocumentRoot /var/www/miosito.com

    &lt;Directory /var/www/miosito.com&gt;
        DirectoryIndex index.php index.html
        Options FollowSymLinks
        AllowOverride All
        Require all granted
    &lt;/Directory&gt;
  
    ErrorLog ${APACHE_LOG_DIR}/miosito_error.log
    CustomLog ${APACHE_LOG_DIR}/miosito_access.log combined
&lt;/VirtualHost&gt;</code></pre>

<p>Per abilitare/disabilitare il sito appena aggiunto</p>

<pre><code># abilito sito creando link nella cartella /etc/apache2/sites-enabled/
sudo a2ensite miosito.com

# rimuovo il link e disabilito sito
sudo a2dissite miosito.com</code></pre>

<p>Ora controlla che non ci siano errori e riavvia apache</p>

<pre><code>sudo apache2ctl configtest
sudo systemctl restart apache2</code></pre>

<p>Se sono in locale per comodità posso aggiungere il mio utente locale al gruppo www-data di apache</p>

<pre><code>sudo usermod -aG www-data $USER

# riavvia macchina
sudo reboot

# controlla gruppi utente corrente
groups</code></pre>

<p>D'ora in poi posso aggiornare i permessi della cartella <code>/var/www</code> nel seguente modo (di modo che possa
modificare i files con il mio utente locale)</p>

<pre><code># Imposta permessi corretti
sudo chown www-data:www-data -R /var/www
sudo find /var/www -type d -exec chmod 775 {} \;
sudo find /var/www -type f -exec chmod 664 {} \;</code></pre>

<p>Come utility creo uno script per aggiornare i permessi della cartella corrente, di modo che possa modificare senza
problemi i files e cartelle con il mio utente locale</p>

<pre><code>sudo nano /usr/local/bin/aggiorna_permessi_web.sh

#!/bin/bash

# Define user and group variables
WEB_USER="www-data"
WEB_GROUP="www-data"

# Script to update permissions recursively from current directory
# Usage: ./update_permissions.sh

# Check if running as root or with sudo
# if [ "$EUID" -ne 0 ]; then
#   echo "Please run as root or with sudo"
#   exit 1
# fi

# Set ownership recursively
echo "Updating ownership to $WEB_USER:$WEB_GROUP..."
sudo chown $WEB_USER:$WEB_GROUP -R .

# Set directory permissions (775)
echo "Setting directory permissions to 775..."
sudo find . -type d -exec chmod 775 {} \;

# Set file permissions (664)
echo "Setting file permissions to 664..."
sudo find . -type f -exec chmod 664 {} \;

echo "Permissions updated successfully!"</code></pre>

<p>Rendi eseguibile lo script con</p>

<pre><code>sudo chmod +x /usr/local/bin/aggiorna_permessi_web.sh</code></pre>

<p>Per vedere i log di apache</p>

<pre><code>sudo tail /var/log/apache2/error.log
sudo tail /var/log/php*-fpm.log</code></pre>

<h3>PHP (versione distro: Ubuntu 8.5, Debian 8.4)</h3>

<p>Ubuntu 26.04 distribuisce PHP 8.5, Debian 13 PHP 8.4. Verifica il candidato prima dell’installazione. Questa opzione
è alternativa alla sezione successiva.</p>

<pre><code>apt-cache policy php php-fpm
sudo apt install imagemagick php-cli php-fpm php-common php-bcmath php-mysql php-bz2 php-curl php-gd php-gmp php-intl php-mbstring php-readline php-xml php-zip php-imagick php-soap
PHP_VER=$(php -r 'echo PHP_MAJOR_VERSION.".".PHP_MINOR_VERSION;')
sudo a2enmod proxy_fcgi setenvif
sudo a2enconf php${PHP_VER}-fpm
sudo systemctl enable --now php${PHP_VER}-fpm</code></pre>

<h3>PHP 8.5 (repository aggiuntivo, opzionale)</h3>

<p>Su Ubuntu 26.04 PHP 8.5 è già disponibile: il PPA di Ondřej Surý è opzionale. Su Debian 13, per ottenere PHP 8.5 al
posto di PHP 8.4 puoi usare il repository Sury. Si tratta di repository esterni alla distribuzione; scegli soltanto il
blocco del tuo sistema.</p>

<p><strong>Solo Ubuntu 26.04:</strong></p>

<pre><code>sudo apt install software-properties-common ca-certificates
sudo add-apt-repository ppa:ondrej/php
sudo apt update</code></pre>

<p><strong>Solo Debian 13:</strong></p>

<pre><code>sudo apt update
sudo apt install lsb-release ca-certificates curl
curl -fSLo /tmp/debsuryorg-archive-keyring.deb https://packages.sury.org/debsuryorg-archive-keyring.deb
sudo dpkg -i /tmp/debsuryorg-archive-keyring.deb
echo "deb [signed-by=/usr/share/keyrings/debsuryorg-archive-keyring.gpg] https://packages.sury.org/php/ trixie main" | sudo tee /etc/apt/sources.list.d/php.list
sudo apt update</code></pre>

<pre><code>sudo apt install imagemagick php8.5-cli php8.5-fpm php8.5-common php8.5-bcmath php8.5-mysql php8.5-bz2 php8.5-curl php8.5-gd php8.5-gmp php8.5-intl php8.5-mbstring php8.5-readline php8.5-xml php8.5-zip php8.5-imagick php8.5-soap
PHP_VER=8.5
sudo a2enmod proxy_fcgi setenvif
sudo a2enconf php8.5-fpm
sudo systemctl enable --now php8.5-fpm</code></pre>

<p>Se una versione FPM precedente è già abilitata, disabilita il relativo file di configurazione Apache (per esempio
<code>sudo a2disconf php8.4-fpm</code>) prima di abilitare quello nuovo. Non lasciare due handler PHP attivi sullo
stesso sito.</p>

<h3>Configurazione PHP e verifica FPM</h3>

<p>Usa la variabile <code>PHP_VER</code> impostata nel percorso scelto sopra. Modifica i file FPM e CLI; la CLI può
avere impostazioni diverse da quelle del sito web.</p>

<pre><code>php -v
php --ini
sudo nano /etc/php/${PHP_VER}/fpm/php.ini
# Se necessario, modifica anche:
sudo nano /etc/php/${PHP_VER}/cli/php.ini</code></pre>

<pre><code>max_execution_time = 300
max_input_time = 300
memory_limit = 512M
post_max_size = 128M
upload_max_filesize = 128M
date.timezone = Europe/Rome
short_open_tag = On</code></pre>

<p>Manteniamo <code>short_open_tag = On</code> per i progetti locali che lo richiedono; nei nuovi file è preferibile
usare <code>&lt;?php</code>. Su un’installazione che usa già mod_php, disabilita il suo modulo prima di passare a
mpm_event; su una macchina nuova con soli pacchetti FPM non occorre.</p>

<pre><code># Solo se presente e abilitato, per esempio:
# sudo a2dismod php8.5
sudo a2dismod mpm_prefork
sudo a2enmod mpm_event proxy_fcgi setenvif
sudo /usr/sbin/php-fpm${PHP_VER} -t
sudo apache2ctl configtest
sudo systemctl restart php${PHP_VER}-fpm apache2</code></pre>

<h3>Xdebug e VS Code (sviluppo locale)</h3>

<pre><code>sudo apt install php${PHP_VER}-xdebug</code></pre>

<p>Il pacchetto carica già l’estensione: non aggiungere un secondo <code>zend_extension</code> a php.ini. Crea un file
aggiuntivo per le impostazioni:</p>

<pre><code>sudo nano /etc/php/${PHP_VER}/mods-available/xdebug-local.ini</code></pre>

<pre><code>xdebug.mode = develop,debug
xdebug.start_with_request = trigger
xdebug.client_host = 192.168.86.1
xdebug.client_port = 9003
xdebug.idekey = vscode</code></pre>

<p><code>192.168.86.1</code> è soltanto un esempio dell’IP dell’host Windows sulla rete VMnet8: sostituiscilo con quello
mostrato da <code>ipconfig</code>. <code>localhost</code> funziona solo se VS Code ascolta nella stessa VM (per esempio
con Remote SSH). Consenti TCP 9003 sul firewall Windows dalla VM. Per attivare il debug usa un trigger, per esempio
<code>?XDEBUG_TRIGGER=1</code>.</p>

<pre><code>sudo phpenmod -v ${PHP_VER} -s ALL xdebug-local</code></pre>

<pre><code>sudo systemctl restart php${PHP_VER}-fpm apache2
php --ri xdebug</code></pre>

<p>Installa l’estensione PHP Debug in VS Code e crea <code>.vscode/launch.json</code>. Se i file sul PC hanno un
percorso diverso da quelli della VM, adatta <code>pathMappings</code>:</p>

<pre><code>{
    "version": "0.2.0",
    "configurations": [{
        "name": "Listen for Xdebug",
        "type": "php",
        "request": "launch",
        "port": 9003,
        "pathMappings": {"/var/www/miosito.com": "${workspaceFolder}"}
    }]
}</code></pre>

<p>Per verificare il PHP servito da Apache, crea temporaneamente <code>info.php</code>, apri
<code>http://IP-SERVER:PORTA/info.php</code> e poi rimuovilo:</p>

<pre><code>echo '&lt;?php phpinfo(); ?&gt;' | sudo tee /var/www/html/info.php
# Dopo la verifica:
sudo rm /var/www/html/info.php</code></pre>

<h3>MariaDB (versione distro)</h3>

<p>Ubuntu 26.04 e Debian 13 offrono MariaDB 11.8 nei repository della distribuzione. Scegli questo percorso oppure
MariaDB 12.3 dal repository ufficiale, senza sovrapporre le due procedure.</p>

<pre><code>apt-cache policy mariadb-server
sudo apt install mariadb-server mariadb-client
sudo systemctl enable --now mariadb
sudo systemctl status mariadb</code></pre>

<h3>MariaDB 12.3 (repository ufficiale)</h3>

<p>I seguenti blocchi riprendono le istruzioni ufficiali fornite per Ubuntu 26.04 e Debian 13. Sono pensati per una
nuova installazione; prima di aggiornare un database esistente esegui un backup e verifica il percorso di upgrade.</p>

<pre><code>sudo apt update
sudo apt install ca-certificates apt-transport-https curl
sudo install -d -m 0755 /etc/apt/keyrings
sudo curl -fSL -o /etc/apt/keyrings/mariadb-keyring.asc https://mariadb.org/mariadb_release_signing_key.pgp
sudo chmod 0644 /etc/apt/keyrings/mariadb-keyring.asc</code></pre>

<p>Per <strong>Ubuntu 26.04</strong> crea <code>/etc/apt/sources.list.d/mariadb.sources</code> con questo contenuto
(scegli solo il blocco del tuo sistema):</p>

<pre><code>X-Repolib-Name: MariaDB
Types: deb
URIs: https://mirror.mva-n.net/mariadb/repo/12.3/ubuntu
Suites: resolute
Components: main main/debug
Signed-By: /etc/apt/keyrings/mariadb-keyring.asc</code></pre>

<p>Per <strong>Debian 13</strong> crea <code>/etc/apt/sources.list.d/mariadb.sources</code> con questo contenuto (scegli
solo il blocco del tuo sistema):</p>

<pre><code>X-Repolib-Name: MariaDB
Types: deb
URIs: https://mirror.mva-n.net/mariadb/repo/12.3/debian
Suites: trixie
Components: main
Signed-By: /etc/apt/keyrings/mariadb-keyring.asc</code></pre>

<pre><code>sudo apt update
apt-cache policy mariadb-server
sudo apt install mariadb-server mariadb-client
sudo systemctl enable --now mariadb
mariadb --version</code></pre>

<h3>Configurazione iniziale e query MariaDB</h3>

<pre><code>sudo systemctl enable --now mariadb
sudo mariadb-secure-installation</code></pre>

<p>Le domande cambiano secondo la versione e la configurazione iniziale. Rimuovi utenti anonimi e database di test e
impedisci il login root remoto. MariaDB usa normalmente <code>unix_socket</code> per root: in questo caso l’accesso
amministrativo è <code>sudo mariadb</code>, senza una password database.</p>

<p>Se scegli l’accesso root con password per il laboratorio locale e l’autologin di phpMyAdmin, configura esplicitamente
quel metodo nel wizard quando disponibile e verifica <code>mariadb -u root -p</code>. Non dare per scontato che
impostare una password cambi automaticamente tutti i metodi di autenticazione. Se hai scelto la password, nei comandi
successivi usa <code>mariadb -u root -p</code> al posto di <code>sudo mariadb</code>. Per i siti crea comunque un utente
dedicato:</p>

<pre><code>sudo mariadb</code></pre>

<pre><code>CREATE DATABASE miosito CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'mario'@'localhost' IDENTIFIED BY 'SOSTITUISCI-CON-UNA-PASSWORD-ROBUSTA';
GRANT ALL PRIVILEGES ON miosito.* TO 'mario'@'localhost';
EXIT;</code></pre>

<h3>Rimuovere una versione PHP o MariaDB</h3>

<p>Prima di rimuovere servizi salva configurazioni, siti e database. Per PHP indica la versione precisa e simula la
rimozione, evitando wildcard generiche su tutte le versioni:</p>

<pre><code>sudo apt -s purge 'php8.4*'
# Dopo aver verificato l’elenco:
sudo apt purge 'php8.4*'
sudo apt autoremove</code></pre>

<p>Per rimuovere MariaDB:</p>

<pre><code>sudo systemctl disable --now mariadb
sudo apt purge mariadb-server mariadb-client
# Solo se è stato aggiunto il repository ufficiale:
sudo rm /etc/apt/sources.list.d/mariadb.sources
sudo apt update</code></pre>

<p>La cancellazione dei dati è un passaggio separato e irreversibile. Solo se vuoi eliminare completamente il database,
dopo il backup:</p>

<pre><code>sudo rm -rf /var/lib/mysql /etc/mysql</code></pre>
<h2>phpMyAdmin</h2>

<p>L’autologin seguente rimane un’opzione per il laboratorio locale e richiede un account MariaDB con password; root con
sola autenticazione unix_socket non può essere usato dal processo web. Per un accesso con login interattivo imposta
<code>auth_type = cookie</code> e ometti user/password dal file. Il segreto deve essere casuale e diverso su ogni
installazione.</p>


<p>Scarichiamo l'ultima versione di phpMyAdmin e rendiamo il sito disponibile 
    sotto <code>http://localhost:[PORTA]/pma</code>.</p>

<p>Procediamo con l'installazione</p>

<pre><code># scarico sorgenti
cd /var/www/html
sudo wget https://www.phpmyadmin.net/downloads/phpMyAdmin-latest-all-languages.tar.gz
sudo tar xzf phpMyAdmin-latest-all-languages.tar.gz
sudo mv phpMyAdmin-*-all-languages pma
sudo rm phpMyAdmin-latest-all-languages.tar.gz

# modifica file config
cd pma
sudo mv config.sample.inc.php config.inc.php
openssl rand -hex 16
sudo nano config.inc.php
# Imposta nel file la stringa casuale di 32 caratteri appena generata:
$cfg['blowfish_secret'] = 'INCOLLA-QUI-LA-STRINGA-GENERATA';

# Solo nel laboratorio locale: login automatico con credenziali configurate
$cfg['Servers'][$i]['user'] = 'root';
$cfg['Servers'][$i]['password'] = 'PASSWORD-ROOT-CONFIGURATA-NEL-LABORATORIO';
$cfg['Servers'][$i]['auth_type'] = 'config';
$cfg['Servers'][$i]['AllowNoPassword'] = false;

# permission
cd /var/www/html/pma
sudo chown -R www-data:www-data .
sudo find . -type d -exec chmod 775 {} \;
sudo find . -type f -exec chmod 664 {} \;</code></pre>


<p>Per proteggere il sito con basic auth</p>
<pre><code>sudo apt install apache2-utils

# Crea il file e imposta la password per il primo utente
sudo htpasswd -c /etc/apache2/.pma_htpasswd [mioutente]

# Imposta i permessi corretti (leggibile solo da Apache e root)
sudo chown root:www-data /etc/apache2/.pma_htpasswd
sudo chmod 640 /etc/apache2/.pma_htpasswd</code></pre>

<p>Dopodiche bisogna modificare i file conf del sito (2 se abilitato https)</p>
<pre><code>sudo nano /etc/apache2/sites-available/miosito.net.conf

&lt;Directory /var/www/miosito.net&gt;
    Options -Indexes +FollowSymLinks
    AllowOverride All

    # Configurazione Basic Auth
    AuthType Basic
    AuthName "Area Riservata phpMyAdmin"
    AuthUserFile /etc/apache2/.pma_htpasswd
    Require valid-user
&lt;/Directory&gt;
</code></pre>

<p>Infine per verificare</p>
<pre><code>sudo apache2ctl configtest
sudo systemctl reload apache2</code></pre>
<h2>WordPress</h2>

<p>Per una configurazione veloce di wordpress seguire questi passaggi. 
    Supponiamo di voler creare il sito web <code>www.miosito.wp</code> avente come 
    cartella root <code>/var/www/www.miosito.wp</code>. 
    Inoltre suppongo sia già stato configurato correttamento il puntamento DNS. 
    Per prima cosa scarichiamo wordpress e creiamo la cartella del sito.</p>

<p>Cominciamo a creare il database <code>miositowp</code> e il relativo 
utente <code>utentesito</code> identificato da una password personale robusta</p>

<pre><code>sudo mariadb
# Oppure, se root usa la password:
# mariadb -u root -p</code></pre>

<pre><code>CREATE DATABASE miositowp DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'utentesito'@'localhost' IDENTIFIED BY 'SOSTITUISCI-CON-UNA-PASSWORD-ROBUSTA';
GRANT ALL ON miositowp.* TO 'utentesito'@'localhost';
EXIT;</code></pre>

<p>Scarichiamo wordpress e creiamo la cartella per il nuovo sito</p>

<pre><code>cd /var/www
sudo wget https://wordpress.org/latest.tar.gz
sudo tar xzf latest.tar.gz
sudo mv wordpress www.miosito.wp
sudo rm latest.tar.gz</code></pre>

<p>Da dentro la cartella del sito appena creato apri in modifica il file config di wordpress</p>

<pre><code>cd /var/www/www.miosito.wp
sudo cp wp-config-sample.php wp-config.php
sudo nano wp-config.php</code></pre>

<p>modifica le seguenti costanti</p>

<pre><code>define( 'DB_NAME', 'miositowp' );
define( 'DB_USER', 'utentesito' );
define( 'DB_PASSWORD', 'SOSTITUISCI-CON-UNA-PASSWORD-ROBUSTA' );
define( 'DB_HOST', 'localhost' );</code></pre>

<p>Visitando <a href="https://api.wordpress.org/secret-key/1.1/salt/">questo sito</a> aggiungi 
queste informazioni casuali sostituendo le costanti presenti</p>

<pre><code>define( 'AUTH_KEY',         '' );
define( 'SECURE_AUTH_KEY',  '' );
define( 'LOGGED_IN_KEY',    '' );
define( 'NONCE_KEY',        '' );
define( 'AUTH_SALT',        '' );
define( 'SECURE_AUTH_SALT', '' );
define( 'LOGGED_IN_SALT',   '' );
define( 'NONCE_SALT',       '' );</code></pre>

<p>Per il laboratorio locale puoi mantenere queste personalizzazioni dopo <code>WP_DEBUG</code>.
<code>WP_AUTO_UPDATE_CORE = false</code> richiede aggiornamenti manuali; <code>ALLOW_UNFILTERED_UPLOADS</code> abilita
tipi di file normalmente esclusi.</p>


<pre><code>define( 'WP_POST_REVISIONS', 5 );
define( 'WP_AUTO_UPDATE_CORE', false );
define( 'ALLOW_UNFILTERED_UPLOADS', true );</code></pre>

<p>Crea ora il file per il sito</p>

<pre><code>sudo tee /etc/apache2/sites-available/www.miosito.wp.conf &gt; /dev/null &lt;&lt;'EOF'
&lt;VirtualHost *:80&gt;
    ServerName www.miosito.wp
    DocumentRoot /var/www/www.miosito.wp
  
    &lt;Directory /var/www/www.miosito.wp&gt;
        DirectoryIndex index.php index.html
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    &lt;/Directory&gt;
  
    ErrorLog ${APACHE_LOG_DIR}/miosito.error.log
    CustomLog ${APACHE_LOG_DIR}/miosito.access.log combined
&lt;/VirtualHost&gt;
EOF</code></pre>

<p>Aggiorna i permessi per la cartella root del sito</p>

<pre><code>sudo chown -R www-data:www-data /var/www/www.miosito.wp
sudo find /var/www/www.miosito.wp -type d -exec chmod 775 {} \;
sudo find /var/www/www.miosito.wp -type f -exec chmod 664 {} \;</code></pre>

<p>Abilita il sito, controlla che non ci siano errori e riavvia apache</p>

<pre><code>sudo a2ensite www.miosito.wp
sudo apache2ctl configtest
sudo systemctl restart apache2
sudo systemctl status apache2</code></pre>

<p>Supponiamo di creare uno script che gestisce la creazione di istanze wordpress 
    sotto la cartella <code>/var/www/html</code>. 
    La porta utilizzata è quella locale di apache overo la <code>34580</code></p>

<pre><code>sudo nano /usr/local/bin/wp-manager.sh</code></pre>

<p>Lo script lo puoi scaricare <a href="../../assets/00009/wp-manager.sh.txt" >da qui</a>. Per rendere eseguibile lo
script</p>

<pre><code>sudo chmod +x /usr/local/bin/wp-manager.sh</code></pre>

<p>Prima dell’uso modifica nello script <code>DISTRO</code> (<code>debian</code> per Ubuntu/Debian, <code>rhel</code>
per Enterprise Linux/Fedora), <code>APACHE_PORT</code>, directory, dominio e credenziali del laboratorio. Lo script
richiede root database con password: non presumere che funzioni con la sola autenticazione socket. La porta dell’URL del
browser è quella esposta sull’host; quella configurata nello script è la porta di Apache nel guest.</p>

<p>Esempi d'uso dello script</p>

<pre><code>wp-manager.sh create miosito
wp-manager.sh delete miosito
wp-manager.sh list</code></pre>

<p>Dopo <code>create</code>, apri il browser 
su <code>http://127.0.0.1:[PORTA]/miosito</code> per completare l'installazione 
di WordPress.</p>
<h2>Certificati SSL/TLS per i siti Apache</h2>

<p>Per la verifica HTTP-01 il dominio deve risolvere al server e la porta pubblica 80 deve essere raggiungibile; apri
anche 443 per il sito HTTPS. Una porta locale come 34580 e un dominio solo nel file hosts non bastano.</p>


<p>Usiamo Certbot con Let's Encrypt per i siti raggiungibili da internet. Let's Encrypt fornisce certificati gratuiti e
riconosciuti da tutti i browser.</p>

<pre><code># Installare Certbot
sudo apt install certbot python3-certbot-apache

# Ottenere e installare il certificato (modifica automaticamente il virtual host)
sudo certbot --apache

# Certbot chiederà:
# - indirizzo email per notifiche di scadenza
# - accettazione termini di servizio
# - se redirigere HTTP → HTTPS automaticamente (consigliato: sì)</code></pre>

<p>Il certificato viene rinnovato automaticamente. Puoi testare il rinnovo con:</p>

<pre><code>sudo certbot renew --dry-run</code></pre>

<p>Per controllare il rinnovo</p>

<pre><code>sudo systemctl status certbot.timer</code></pre>

<p>Per Elencare i certificati Let's Encrypt gestiti da Certbot</p>

<pre><code>sudo certbot certificates</code></pre>

<p>Per rimuovere un certificato Let's Encrypt:</p>

<pre><code># Cancellare il certificato (non equivale a revocarlo)
sudo certbot delete

# Dopo la cancellazione, rimuovere il virtual host HTTPS se non più necessario
# Disabilita il nome effettivo del sito HTTPS prima di cancellarne la configurazione:
sudo a2dissite miosito-le-ssl.conf
sudo apache2ctl configtest
sudo systemctl reload apache2</code></pre>

<p>Solo se non esiste già un timer o un job del pacchetto puoi configurare il seguente cron. Non affiancarlo a una
pianificazione già attiva.</p>


<pre><code># sudo crontab -e
0 12 * * * /usr/bin/certbot renew --quiet</code></pre>
<h2>Basic Auth Apache</h2>

<p>Installa lo strumento con <code>sudo apt install apache2-utils</code>, poi crea il file delle password.</p>


<pre><code># Crea la directory per i file di auth (fuori dal webroot)
sudo mkdir -p /etc/apache2/auth

# Crea il primo utente (-c crea il file, usalo solo la prima volta)
sudo htpasswd -c /etc/apache2/auth/pma.htpasswd nomeutente

# Per aggiungere altri utenti (senza -c, altrimenti sovrascrive)
sudo htpasswd /etc/apache2/auth/pma.htpasswd altrouser</code></pre>

<p>Poi modifica il file conf ssl di apache, aggiungendo la direttiva <strong>&lt;Location&gt;</strong></p>

<pre><code>&lt;IfModule mod_ssl.c&gt;
&lt;VirtualHost *:443&gt;
    ServerName ....
    DocumentRoot ....

    &lt;Directory ....&gt;
        ....
    &lt;/Directory&gt;

    # Basic Auth tramite Location (ha precedenza su .htaccess)
    &lt;Location "/"&gt;
        AuthType Basic
        AuthName "Area Riservata"
        AuthUserFile /etc/apache2/auth/pma.htpasswd
        Require valid-user
    &lt;/Location&gt;

    ErrorLog ....
    CustomLog ....

    SSLCertificateFile ....
    SSLCertificateKeyFile ....
    Include ....
&lt;/VirtualHost&gt;
&lt;/IfModule&gt;</code></pre>

<p>Il virtual host sulla porta 80 può restare senza Basic Auth soltanto se effettua già il redirect a HTTPS. Verifica il
redirect configurato da Certbot.</p>


<p>Aggiusta i permessi sul file htpasswd</p>

<pre><code>sudo chown root:www-data /etc/apache2/auth/pma.htpasswd
sudo chmod 640 /etc/apache2/auth/pma.htpasswd</code></pre>

<p>Verifica la configurazione e riavvia Apache</p>

<pre><code># Controlla che non ci siano errori di sintassi
sudo apachectl configtest

# Riavvia Apache
sudo systemctl reload apache2</code></pre>
<h2>Altri programmi</h2>

<h3>Node e NPM</h3>

<p>NVM installa Node per l’utente corrente: non usare sudo con nvm/npm. Verifica la versione dello script nella <a
href="https://github.com/nvm-sh/nvm#installing-and-updating">documentazione NVM</a>.</p>


<pre><code>curl -o- https://raw.githubusercontent.com/nvm-sh/nvm/v0.40.8/install.sh | bash
export NVM_DIR="$HOME/.nvm"
[ -s "$NVM_DIR/nvm.sh" ] &amp;&amp; \. "$NVM_DIR/nvm.sh"

nvm install --lts</code></pre>

<h3>Composer, Dart-SASS e WP-CLI</h3>
<pre><code># ==============================================================================
# PREPARAZIONE DIRECTORY BASE
# ==============================================================================
mkdir -p "$HOME/Progs/composer" "$HOME/Progs/dart-sass" "$HOME/Progs/wp-cli"


# ==============================================================================
# 1. COMPOSER
# ==============================================================================
php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
EXPECTED_SIGNATURE=$(curl -fsSL https://composer.github.io/installer.sig)
ACTUAL_SIGNATURE=$(php -r "echo hash_file('sha384', 'composer-setup.php');")
if [ "$EXPECTED_SIGNATURE" != "$ACTUAL_SIGNATURE" ]; then
    echo "Firma installer Composer non valida" &gt;&amp;2
    rm composer-setup.php
    exit 1
fi
php composer-setup.php --install-dir="$HOME/Progs/composer" --filename=composer
rm composer-setup.php


# ==============================================================================
# 2. DART-SASS
# ==============================================================================
DART_SASS_VERSION="1.105.1"

ARCH=$(uname -m)
if [ "$ARCH" = "x86_64" ]; then
    SASS_ARCH="x64"
elif [ "$ARCH" = "aarch64" ]; then
    SASS_ARCH="arm64"
else
    SASS_ARCH="$ARCH"
fi

mkdir -p "$HOME/Progs/dart-sass"

curl -sL "https://github.com/sass/dart-sass/releases/download/${DART_SASS_VERSION}/dart-sass-${DART_SASS_VERSION}-linux-${SASS_ARCH}.tar.gz" -o /tmp/dart-sass.tar.gz
tar -xzf /tmp/dart-sass.tar.gz -C "$HOME/Progs/dart-sass" --strip-components=1
rm /tmp/dart-sass.tar.gz


# ==============================================================================
# 3. WP-CLI
# ==============================================================================
curl -sO https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar
chmod +x wp-cli.phar
mv wp-cli.phar "$HOME/Progs/wp-cli/wp"


# ==============================================================================
# 4. CONFIGURAZIONE PATH (~/.bashrc)
# ==============================================================================
cat &lt;&lt; 'EOF' &gt;&gt; "$HOME/.bashrc"
export PATH="$HOME/Progs/composer:$HOME/Progs/dart-sass:$HOME/Progs/wp-cli:$PATH"
EOF

# Esporta i percorsi nella sessione corrente
export PATH="$HOME/Progs/composer:$HOME/Progs/dart-sass:$HOME/Progs/wp-cli:$PATH"


# ==============================================================================
# 5. TEST ESEGUIBILI
# ==============================================================================
composer --version
sass --version
wp --info</code></pre>
<h2>Fonti e versioni di riferimento</h2>

<ul>
<li><a href="https://documentation.ubuntu.com/release-notes/26.04/summary-for-lts-users/">Ubuntu 26.04: note di rilascio
e PHP 8.5</a></li>
<li><a href="https://packages.debian.org/trixie/php-fpm">Debian 13: PHP-FPM 8.4</a></li>
<li><a href="https://packages.sury.org/php/README.txt">Istruzioni repository PHP Sury per Debian</a></li>
<li><a href="https://mariadb.org/download/?t=repo-config">Configuratore repository MariaDB</a></li>
<li><a
href="https://mariadb.com/docs/server/clients-and-utilities/deployment-tools/mariadb-secure-installation">MariaDB:
configurazione iniziale e autenticazione root</a></li>
<li><a href="https://docs.phpmyadmin.net/en/latest/config.html">Configurazione phpMyAdmin</a></li>
<li><a href="https://xdebug.org/docs/step_debug">Xdebug: debug remoto e trigger</a></li>
<li><a href="https://eff-certbot.readthedocs.io/en/stable/using.html">Certbot: uso, rinnovo e cancellazione</a></li>
</ul>
