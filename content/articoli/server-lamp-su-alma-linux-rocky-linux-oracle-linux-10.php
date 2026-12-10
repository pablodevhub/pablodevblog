<p>Guida per <strong>AlmaLinux 10, Rocky Linux 10, Oracle Linux 10 e Fedora Linux 44</strong> (Server o Workstation
tradizionale, non Atomic). I comandi sono per Bash. Le sezioni distinguono i repository Enterprise Linux da quelli
Fedora. Ultima revisione: 18 ottobre 2026.</p>

<h2>Comandi di base e configurazione iniziale</h2>

<p>Questa guida assume che Linux (AlmaLinux 10, Rocky Linux 10, Oracle Linux 10 oppure Fedora 44) sia 
    disponibile come macchina remota (attraverso servizi come digital oceans, oppure aruba cloud) 
    oppure che giri come macchina virtuale (VMware).</p>

<p>Nel caso di una macchina locale la modalità di rete utilizzata è <strong>NAT</strong>, con macchina host Windows
11.</p>

<p>La guida è compatibile anche se usi linux su Virtualbox, l'unica differenza è come fare i port forwarding</p>

<h3>Port Forwarding</h3>

<p>Recuperare l'ip della macchina virtuale. Dal terminale della VM Linux eseguire il comando <code>ip a</code>. 
    Nel mio caso l'ip della macchina è <code>192.168.86.128</code></p>

<p>Dalla interfaccia di VMware accedi alla voce di menu <code>Edit / Virtual Network Editor</code></p>

<p>Clicca sul pulsante <strong>Change Settings</strong></p>

<figure class="article-image">
    <a href="../../assets/00004/01.webp">
        <img src="../../assets/00004/01.webp" width="616" height="563" loading="lazy" alt="">
    </a>
</figure>

<p>Clicca sulla riga <strong>VMnet8</strong> e poi su <strong>NAT settings</strong></p>

<figure class="article-image">
    <a href="../../assets/00004/02.jpg">
        <img src="../../assets/00004/02.jpg" width="809" height="688" loading="lazy" alt="">
    </a>
</figure>

<p>Cliccare sul tasto <strong>Add</strong> e impostare la regole seguendo come da immagine, modificando dove serve</p>

<figure class="article-image">
    <a href="../../assets/00004/03.jpg">
        <img src="../../assets/00004/03.jpg" width="386" height="245" loading="lazy" alt="">
    </a>
</figure>

<p>L'immagine precedente imposta la regola per accedere alla macchina con ssh. 
    Per accedere alla macchina posso usare il comando seguente, sostituendo il nome utente reale</p>

<pre><code>ssh nomeutente@localhost -p 34522</code></pre>

<h3>Utente locale</h3>

<p>Se accedi soltanto come root, crea un utente e aggiungilo al gruppo <code>wheel</code>, abilitato a usare sudo.
Sostituisci <code>mario</code> con il tuo nome utente, poi accedi con il nuovo account.</p>

<pre><code># Da eseguire come root
dnf install sudo
useradd -m mario
passwd mario
usermod -aG wheel mario</code></pre>

<h3>VMware Tools</h3>

<pre><code>sudo dnf install open-vm-tools
sudo systemctl enable --now vmtoolsd
vmware-toolbox-cmd -v
# Solo per una VM con desktop grafico:
sudo dnf install open-vm-tools-desktop</code></pre>

<h3>Comandi di sistema essenziali</h3>

<p>Ecco i comandi che userai di più nella gestione quotidiana</p>

<pre><code># Aggiornare il sistema
sudo dnf update -y

# Riavviare / spegnere
sudo reboot
sudo shutdown -h now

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
htop          # più leggibile, installa con: sudo dnf install htop -y
df -h         # spazio disco
free -h       # memoria RAM</code></pre>

<h3>Abilitare CRB, EPEL e REMI</h3>

<p>Su <strong>AlmaLinux e Rocky Linux 10</strong>, CRB ed EPEL forniscono dipendenze e programmi aggiuntivi. REMI è
opzionale e serve qui per PHP 8.5.</p>

<pre><code>sudo dnf install dnf-plugins-core
sudo dnf config-manager --set-enabled crb
sudo dnf install epel-release
sudo dnf install https://rpms.remirepo.net/enterprise/remi-release-10.rpm
sudo dnf upgrade --refresh</code></pre>

<p>Su <strong>Oracle Linux 10</strong> il repository corrispondente a CRB si chiama
<code>ol10_codeready_builder</code>:</p>

<pre><code>sudo dnf install dnf-plugins-core
sudo dnf config-manager --set-enabled ol10_codeready_builder
sudo dnf install https://dl.fedoraproject.org/pub/epel/epel-release-latest-10.noarch.rpm
sudo dnf install https://rpms.remirepo.net/enterprise/remi-release-10.rpm
sudo dnf upgrade --refresh</code></pre>

<p><strong>Fedora 44:</strong> non installare EPEL, CRB o <code>remi-release-10.rpm</code>. PHP 8.5 è già nei repository
Fedora; per questa guida non occorre REMI. Fedora usa DNF5, mentre i sistemi Enterprise Linux qui descritti usano
DNF4.</p>

<h3>Disabilitare SELinux</h3>

<p>In questa configurazione di sviluppo scegliamo di <strong>disabilitare completamente SELinux</strong>, anche su
Fedora 44. Impostiamo il file di configurazione e il parametro del kernel <code>selinux=0</code>; la sola modifica del
file non garantisce la disattivazione completa sui kernel moderni.</p>

<pre><code>sudo dnf install grubby
sudo sed -i 's/^SELINUX=.*/SELINUX=disabled/' /etc/selinux/config
sudo grubby --update-kernel=ALL --args="selinux=0"
sudo reboot</code></pre>

<p>Dopo il riavvio verifica: <code>getenforce</code> deve restituire <code>Disabled</code>. <code>setenforce 0</code> da
solo imposta soltanto la modalità permissive e non equivale a disabilitare SELinux.</p>

<pre><code>getenforce
cat /proc/cmdline</code></pre>

<h3>Impostare il timezone</h3>

<p>Verifica che il tuo timezone sia corretto, e nel caso correggilo con i seguenti comandi</p>

<pre><code># Verificare
timedatectl
date

# Elencare i timezone disponibili (filtrando per Europa)
timedatectl list-timezones | grep Europe

# Impostare Roma
sudo timedatectl set-timezone Europe/Rome</code></pre>

<h3>Programmi aggiuntivi</h3>

<p>Opzionalmente puoi installare i seguenti programmi aggiuntivi</p>

<pre><code>sudo dnf install wget curl zip unzip nano tar rsync dos2unix wl-clipboard</code></pre>

<p>Su Enterprise Linux abilita prima EPEL; su Fedora 44 usa direttamente i repository della distribuzione</p>

<pre><code>sudo dnf install htop</code></pre>

<h3>Gestione pacchetti con DNF</h3>

<p>Questi comandi comuni funzionano con DNF4 su Enterprise Linux 10 e DNF5 su Fedora 44.</p>

<pre><code>sudo dnf upgrade --refresh
sudo dnf install nome-pacchetto
sudo dnf remove nome-pacchetto
dnf search termine
dnf info nome-pacchetto
dnf list --installed
dnf list --installed | grep php
dnf repolist
dnf history
sudo dnf autoremove
sudo dnf clean all</code></pre>
<h2>Firewall (firewalld)</h2>

<p>AlmaLinux, Rocky Linux, Oracle Linux 10 e Fedora 44 usano firewalld, normalmente con backend nftables. Il concetto
base è quello 
    delle zone: ogni interfaccia di rete viene assegnata a una zona con regole specifiche. 
    La zona di default è public</p>

<p>Comandi base</p>

<pre><code># Stato del firewall
sudo systemctl status firewalld
sudo firewall-cmd --state

# Avviare e abilitare al boot
sudo systemctl enable --now firewalld

# Vedere tutte le regole attive
sudo firewall-cmd --list-all

# Vedere le zone disponibili
sudo firewall-cmd --get-zones
sudo firewall-cmd --get-active-zones</code></pre>

<p>Abilitare servizi http e https</p>

<pre><code># Aggiungere http e https (permanente)
sudo firewall-cmd --permanent --add-service=http
sudo firewall-cmd --permanent --add-service=https

# Ricaricare per applicare le modifiche permanenti
sudo firewall-cmd --reload

# Verificare
sudo firewall-cmd --list-services</code></pre>

<p>Abilitare RDP</p>

<pre><code>sudo firewall-cmd --permanent --add-port=3389/tcp  
sudo firewall-cmd --reload</code></pre>

<p>Aprire porte singole</p>

<pre><code># Aprire la porta 3389 (TCP)
sudo firewall-cmd --permanent --add-port=3389/tcp

# Aprire una porta custom, es. 8080
sudo firewall-cmd --permanent --add-port=8080/tcp

# Aprire un range di porte
sudo firewall-cmd --permanent --add-port=8080-8090/tcp

# Ricaricare
sudo firewall-cmd --reload

# Verificare le porte aperte
sudo firewall-cmd --list-ports</code></pre>

<p>Rimuovere regole</p>

<pre><code># Rimuovere un servizio
sudo firewall-cmd --permanent --remove-service=http

# Rimuovere una porta
sudo firewall-cmd --permanent --remove-port=3389/tcp

# Ricaricare
sudo firewall-cmd --reload</code></pre>

<p>Per disabilitare e fermare il firewall</p>

<pre><code>sudo systemctl stop firewalld
sudo systemctl disable firewalld

# per verifica
sudo systemctl status firewalld</code></pre>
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

<pre><code>sudo dnf install stress-ng</code></pre>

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

<h3>Aprire porte 80 e 443 per macchina oracle linux</h3>

<p>Se usi una macchina virtuale "Always Free" creata su Oracle Cloud assicurati di avere 
    le porte 443 e 80 aperte. Per fare ciò segui questi screenshot.</p>

<p>Entra dentro la sezione "Networking" della macchina. Nella sezione "Attached VNICs" 
    clicca sul link che porta alla tua subnet</p>

<figure class="article-image">
    <a href="../../assets/00004/04.webp">
        <img src="../../assets/00004/04.webp" width="1406" height="415" loading="lazy" alt="">
    </a>
</figure>

<p>Vai nel tab "Security" e infine clicca sulla riga relativa alla security list</p>

<figure class="article-image">
    <a href="../../assets/00004/05.webp">
        <img src="../../assets/00004/05.webp" width="1417" height="534" loading="lazy" alt="">
    </a>
</figure>

<p>Naviga nel tab "Security rules" e infine aggiungi le regole per le porte 80 e 443 se non esistono</p>

<figure class="article-image">
    <a href="../../assets/00004/06.webp">
        <img src="../../assets/00004/06.webp" width="1403" height="682" loading="lazy" alt="">
    </a>
</figure>

<figure class="article-image">
    <a href="../../assets/00004/07.webp">
        <img src="../../assets/00004/07.webp" width="1305" height="422" loading="lazy" alt="">
    </a>
</figure>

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

<p>L'autenticazione con chiave SSH è più sicura della password. Generi una coppia di 
    chiavi sul tuo PC, copi la chiave pubblica sul server, e da quel momento ti connetti 
    senza digitare la password.</p>

<p>Installa <code>ssh</code> sul server</p>

<pre><code>sudo dnf install openssh-server
sudo systemctl enable --now sshd

# per verificare ssh
sudo systemctl status sshd</code></pre>

<p>Genera la coppia di chiavi in locale, sul tuo PC</p>

<pre><code># Sul tuo computer locale (Windows PowerShell / macOS / Linux)
ssh-keygen -t ed25519 -C 'mio-server-oracle'

# Ti chiede dove salvare (default: ~/.ssh/id_ed25519)
# e una passphrase opzionale (consigliata)

# Verrà creata:
#   ~/.ssh/id_ed25519       (chiave privata - non condividere mai!)
#   ~/.ssh/id_ed25519.pub   (chiave pubblica - questa va sul server)</code></pre>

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
sudo /usr/sbin/sshd -t &amp;&amp; sudo systemctl restart sshd

# Aprire la porta SSH nel firewall (se non già aperta)
sudo firewall-cmd --permanent --add-service=ssh
sudo firewall-cmd --reload</code></pre>

<p>Crea il file config SSH locale (sul tuo PC). Il file <code>~/.ssh/config</code> ti permette di 
    definire alias e impostazioni per ogni server, evitando di digitare ogni volta ip, 
    utente e chiave.</p>

<pre><code>nano ~/.ssh/config</code></pre>

<pre><code>Host oracle-dev
    HostName 192.168.1.100
    User mario
    IdentityFile ~/.ssh/id_ed25519
    Port 22

Host oracle-prod
    HostName 10.0.0.50
    User deploy
    IdentityFile ~/.ssh/id_ed25519_prod</code></pre>

<p>Modifica le permission del file creato</p>

<pre><code>chmod 600 ~/.ssh/config
sudo chown $USER:$USER ~/.ssh/config</code></pre>

<p>Con questo file puoi connetterti semplicemente con <code>ssh oracle-dev</code></p>

<h3>Macchina locale VMWare</h3>

<p>Con VMware in modalità NAT e il port forwarding configurato, non ti connetti 
    direttamente all'IP della VM ma all'IP dell'host Windows sulla porta mappata.</p>

<p>Nel mio caso specifico ho fatto port forwarding della porta <strong>34522</strong> dell'host, 
sulla porta <strong>22</strong> del guest. Quindi per collegarmi alla macchina posso fare come segue</p>

<pre><code># Da PowerShell o terminale Windows
ssh mario@127.0.0.1 -p 34522

# Da un altro PC: 192.168.1.10 è l’IP LAN dell’host Windows, non della VM
ssh mario@192.168.1.10 -p 34522</code></pre>

<p>Se vuoi semplificare il comando, aggiungi una voce al file ~/.ssh/config sul tuo 
    PC Windows (C:\Users\mario\.ssh\config):</p>

<pre><code>Host oracle-dev
    HostName 127.0.0.1
    User mario
    Port 34522</code></pre>

<p>Da quel momento ti basta:</p>

<pre><code>ssh oracle-dev</code></pre>
<h2>Fail2ban</h2>

<p>Proteggiamo SSH leggendo il journal systemd. Su Enterprise Linux abilita prima EPEL; su Fedora 44 non serve. La porta
è quella di SSH nel guest (normalmente 22), anche se il NAT espone 34522 sull’host.</p>

<pre><code>sudo dnf install fail2ban fail2ban-firewalld</code></pre>

<p>Crea <code>/etc/fail2ban/jail.local</code> con il contenuto seguente:</p>

<pre><code>[DEFAULT]
backend = systemd
banaction = firewallcmd-rich-rules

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
sudo firewall-cmd --list-rich-rules
sudo fail2ban-client set sshd unbanip 192.0.2.123
sudo journalctl -u fail2ban -n 50 --no-pager</code></pre>
<h2>Git con GitHub e Bitbucket</h2>

<p>Installazione e configurazione base</p>

<pre><code>sudo dnf install git

# Configurazione globale
git config --global user.name 'NomeCognome'
git config --global user.email 'nome@esempio.it'

# Verificare
git config --list</code></pre>

<p>Se la cartella <code>~/.ssh</code> non esiste creala ora</p>

<pre><code>mkdir -p ~/.ssh
chmod 700 ~/.ssh</code></pre>

<p>Autenticazione con chiave SSH: Sia GitHub che Bitbucket supportano l'autenticazione 
    tramite chiave SSH. Il processo è lo stesso per entrambi.</p>

<pre><code># Generare una chiave dedicata per GitHub
ssh-keygen -t ed25519 -C 'mario@esempio.it' -f ~/.ssh/id_github

# Generare una chiave dedicata per Bitbucket
ssh-keygen -t ed25519 -C 'mario@esempio.it' -f ~/.ssh/id_bitbucket

# Aggiungere le chiavi all'agente SSH
eval "$(ssh-agent -s)"
# comandi per aggiungere chiavi
ssh-add ~/.ssh/id_github
ssh-add ~/.ssh/id_bitbucket

# per verificare le chiavi caricate
ssh-add -l</code></pre>

<p>Per visualizzare le chiavi pubbliche da copiare su GitHub/Bitbucket</p>

<pre><code>cat ~/.ssh/id_github.pub
cat ~/.ssh/id_bitbucket.pub</code></pre>

<p>Copia il contenuto di ogni .pub nelle rispettive impostazioni SSH del tuo account:</p>

<ul>
<li>GitHub → Settings → SSH Keys</li>
<li>Bitbucket → Personal settings → SSH keys</li>
</ul>

<p>File config SSH per Git</p>

<pre><code># nano ~/.ssh/config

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
    <a href="../../assets/00004/08.webp">
        <img src="../../assets/00004/08.webp" width="769" height="446" loading="lazy" alt="">
    </a>
</figure>

<p>Supponiamo di montare la cartella condivisa <code>d</code>. Crea la cartella dentro <code>/mnt</code></p>

<pre><code>sudo mkdir -p /mnt/d
sudo chown $USER:$USER /mnt/d</code></pre>

<p>Assicurati che il comando <code>vmware-hgfsclient</code> venga eseguito correttamente. 
    In caso contrario ti mancano le open-vm-tools che puoi installare così</p>

<pre><code>sudo dnf install open-vm-tools fuse</code></pre>

<p>Per montare la cartella host sulla cartella <code>/mnt/d</code> di linux lanciare il seguente 
    comando da terminale</p>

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

<p>Samba permette di esporre cartelle Linux come share di rete accessibili da Windows. 
    L'utente Samba avrà lo stesso nome dell'utente Linux (mario), con una password Samba separata.</p>

<p>Dato che uso NAT sulla macchina virtuale devo fare il port forwarding di una porta 
    della macchina windows sulla macchina linux</p>

<pre><code>esempio 34545 -&gt; 445</code></pre>

<p>Procedo con l’installazione di Samba. L’opzione Windows <code>/TCPPORT</code> richiede Windows 11 24H2 o successivo;
sulle versioni precedenti usa l’IP della VM raggiungibile dall’host sulla porta standard 445. Vedi la <a
href="https://learn.microsoft.com/en-us/windows-server/storage/file-server/smb-ports?tabs=powershell">documentazione
Microsoft</a>.</p>


<pre><code># Installare Samba
sudo dnf install samba samba-client

# Abilitare e avviare
sudo systemctl enable --now smb nmb

# Aprire il firewall
sudo firewall-cmd --permanent --add-service=samba
sudo firewall-cmd --reload</code></pre>

<p>Configura la share nel file <code>smb.conf</code>:</p>

<pre><code># sudo nano /etc/samba/smb.conf
[home-mario]
    comment = Home di Mario
    path = /home/mario
    valid users = mario
    read only = no
    browsable = yes
    create mask = 0664
    directory mask = 0775
    force user = mario
    force group = mario</code></pre>

<p>Ora aggiungo la password all'utente samba</p>

<pre><code>sudo smbpasswd -a mario

# Riavviare Samba
sudo systemctl restart smb</code></pre>

<p>Da Windows, apri Esplora File e digita nella barra degli indirizzi <code>\\ip-del-server</code>. 
    Dato però che ho mappato la porta <code>34545</code> (host) sulla macchina <code>445</code> (linux) posso 
    attaccare una directory di rete temporanea a windows specificando la porta di connessione.</p>

<pre><code>net use T: \\127.0.0.1\home-mario   /TCPPORT:34545 /user:mario

# per togliere la cartella di rete
NET USE T: /DELETE</code></pre>

<p>Inserisci come credenziali mario e la password impostata con smbpasswd. Poiché mario è 
    proprietario della propria home, avrà già pieno accesso in lettura e scrittura senza 
    bisogno di modificare permessi.</p>
<h2>Stack LAMP</h2>

<h3>Apache</h3>

<p>Installiamo Apache (httpd) e lo configuriamo per supportare WordPress, Laravel e phpMyAdmin.</p>

<p>Procediamo con l'installazione</p>

<pre><code># Installazione
sudo dnf install httpd httpd-tools mod_ssl

# Abilitare e avviare
sudo systemctl enable --now httpd</code></pre>

<p>Se la macchina è remota aggiungiamo le seguenti regole al firewall</p>

<pre><code># lancia i seguenti comandi per aprire il firewall
sudo firewall-cmd --permanent --add-service=http
sudo firewall-cmd --permanent --add-service=https
sudo firewall-cmd --reload</code></pre>

<p>Per comodità decido di settare una variabile che riassume la porta utilizzata dal 
    web server apache</p>

<pre><code>export APACHE_PORT=80
echo "export APACHE_PORT=80" &gt;&gt; ~/.bashrc</code></pre>

<p>Se stai usando la macchina locale con NAT di seguito considero di aver fatto il port 
    forwarding dalla porta <strong>34580</strong> (host) alla <strong>34580</strong> (guest). 
    Quindi il web server apache risponderà all'indirizzo <code>http://localhost:34580</code>. 
    Apporta le seguenti modifiche</p>

<pre><code>export APACHE_PORT=34580

sudo nano /etc/httpd/conf/httpd.conf

# Assicurati che ci sia la seguente riga:
Listen 34580
  
# lancia i seguenti comandi per aprire il firewall
sudo firewall-cmd --zone=public --permanent --add-port=34580/tcp
sudo firewall-cmd --reload</code></pre>

<p>La DocumentRoot predefinita è <code>/var/www/html</code>; le directory dei siti aggiuntivi saranno sotto
<code>/var/www</code></p>

<p>Modifica il file di configurazione principale:</p>

<pre><code>sudo nano /etc/httpd/conf/httpd.conf

# Cerca la riga #ServerName www.example.com:80 e sostituiscila con:
ServerName localhost

# assicurati che ci sia "AllowOverride All"
&lt;Directory "/var/www/html"&gt;
    Options -Indexes +FollowSymLinks
    AllowOverride All
    Require all granted
&lt;/Directory&gt;</code></pre>

<p>Aggiungi il virtualhost per la cartella <code>/var/www/html</code> che risponde all'indirizzo ip della 
    macchina. Inserisci servername e la porta corretta (NON scrivere $APACHE_PORT che non 
    funziona correttamente).</p>

<pre><code>sudo nano /etc/httpd/conf.d/000-default.conf

&lt;VirtualHost *:80&gt;
	ServerName localhost
	DocumentRoot /var/www/html
  
	&lt;Directory "/var/www/html"&gt;
		Options -Indexes +FollowSymLinks
		AllowOverride All
		Require all granted
	&lt;/Directory&gt;
  
	ErrorLog /var/log/httpd/error.log
	CustomLog /var/log/httpd/access.log combined
&lt;/VirtualHost&gt;</code></pre>

<p>Disabilita il conf <code>welcome.conf</code></p>

<pre><code>sudo mv /etc/httpd/conf.d/welcome.conf /etc/httpd/conf.d/welcome.conf.old</code></pre>

<p>Riavvia Apache e controlla lo status</p>

<pre><code>sudo systemctl restart httpd
sudo systemctl status httpd</code></pre>

<p>Prima di abilitare un nuovo sito crea la DocumentRoot, per esempio <code>sudo mkdir -p /var/www/miosito.com</code>
(oppure <code>/var/www/miosito</code> se usi quel nome). In locale aggiungi il dominio al file hosts di Windows,
puntandolo all’host per NAT o all’IP del guest per accesso diretto. La porta nel VirtualHost deve coincidere con la
porta in ascolto nel guest, non necessariamente con quella esposta sull’host.</p>

<p>Per ogni sito crea un file di configurazione separato in <code>/etc/httpd/conf.d/</code>. Inserisci 
    la porta corretta, non scrivere $APACHE_PORT che non lo legge correttamente.</p>

<pre><code>sudo nano /etc/httpd/conf.d/miosito.conf

&lt;VirtualHost *:80&gt;
    ServerName miosito.local
    DocumentRoot /var/www/miosito

    &lt;Directory /var/www/miosito&gt;
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    &lt;/Directory&gt;
  
    ErrorLog /var/log/httpd/miosito-error.log
    CustomLog /var/log/httpd/miosito-access.log combined
&lt;/VirtualHost&gt;</code></pre>

<p>Se sono in locale per comodità posso aggiungere il mio utente locale al gruppo apache</p>

<pre><code>sudo usermod -aG apache $USER

# riavvia macchina
sudo reboot

# controlla gruppi utente corrente
groups</code></pre>

<p>D'ora in poi posso aggiornare i permessi della cartella <code>/var/www</code> nel seguente modo 
    (di modo che posso modificare i files con il mio utente locale)</p>

<pre><code># Imposta permessi corretti
sudo chown -R apache:apache /var/www
sudo find /var/www -type d -exec chmod 775 {} \;
sudo find /var/www -type f -exec chmod 664 {} \;</code></pre>

<p>Come utility creo uno script per aggiornare i permessi della cartella corrente, di modo che 
    possa modificare senza problemi i files e cartelle con il mio utente locale</p>

<pre><code>sudo nano /usr/local/bin/aggiorna_permessi_web.sh

#!/bin/bash

# Define user and group variables
WEB_USER="apache"
WEB_GROUP="apache"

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

<pre><code># Log di errore principale
sudo tail -f /var/log/httpd/error_log

# Log accessi
sudo tail -f /var/log/httpd/access_log

# Log dei virtual host specifici
sudo tail -f /var/log/httpd/miosito-error.log

# Testare la configurazione senza riavviare
sudo apachectl configtest

# Ricaricare la configurazione
sudo systemctl reload httpd</code></pre>

<h3>PHP (versione distro)</h3>

<p>Fedora 44 fornisce già PHP 8.5; su Enterprise Linux 10 verifica la versione proposta dai repository attivi, senza
presumere che sia 8.5. Questa installazione è alternativa al percorso REMI successivo.</p>

<pre><code>dnf info php php-fpm
sudo dnf install php php-cli php-fpm php-mysqlnd php-gd php-mbstring php-xml php-bcmath php-intl php-soap
sudo systemctl enable --now php-fpm</code></pre>

<h3>PHP 8.5 (REMI, solo Enterprise Linux 10)</h3>

<p>Dopo aver configurato CRB, EPEL e REMI nella sezione iniziale, su AlmaLinux/Rocky/Oracle Linux 10 seleziona lo stream
8.5. Questi comandi non vanno eseguiti su Fedora 44, dove usiamo PHP 8.5 della distro.</p>

<pre><code>sudo dnf module list php
# Nuova installazione:
sudo dnf module reset php
sudo dnf module enable php:remi-8.5
sudo dnf install php php-cli php-fpm php-mysqlnd php-gd php-mbstring php-xml php-bcmath php-intl php-soap
# Se PHP è già installato da un altro stream, usa invece:
# sudo dnf module switch-to php:remi-8.5/common
sudo systemctl enable --now php-fpm</code></pre>

<p>Estensioni opzionali: cerca prima i nomi disponibili nel repository scelto. JSON è parte di PHP 8; evita di
aggiungere indiscriminatamente vecchi nomi come <code>php-mcrypt</code> o <code>php-xmlrpc</code>.</p>

<pre><code>dnf search php-pecl-zip php-pecl-imagick php-pecl-xdebug3
# Installa soltanto quelle disponibili e necessarie:
sudo dnf install php-pecl-zip php-pecl-imagick</code></pre>

<h3>Configurazione PHP e verifica FPM</h3>

<p>Modifica <code>/etc/php.ini</code>; il pool FPM è in <code>/etc/php-fpm.d/www.conf</code>. Il collegamento di Apache
a PHP-FPM è predisposto dai pacchetti in <code>/etc/httpd/conf.d/php.conf</code>.</p>

<pre><code>php -v
php --ini
sudo nano /etc/php.ini</code></pre>

<pre><code>max_execution_time = 300
max_input_time = 300
upload_max_filesize = 128M
post_max_size = 128M
memory_limit = 512M
date.timezone = Europe/Rome
short_open_tag = On</code></pre>

<pre><code>sudo /usr/sbin/php-fpm -t
sudo apachectl configtest
sudo systemctl restart php-fpm httpd</code></pre>

<h3>Xdebug e VS Code (sviluppo locale)</h3>

<pre><code>sudo dnf install php-pecl-xdebug3</code></pre>

<p>Su Fedora il pacchetto si chiama <code>php-pecl-xdebug3</code>; verifica il nome disponibile anche con REMI. Il
pacchetto carica già l’estensione: non aggiungere un secondo <code>zend_extension</code> a php.ini. Crea un file
aggiuntivo per le impostazioni:</p>

<pre><code>sudo nano /etc/php.d/99-xdebug-local.ini</code></pre>

<pre><code>xdebug.mode = develop,debug
xdebug.start_with_request = trigger
xdebug.client_host = 192.168.86.1
xdebug.client_port = 9003
xdebug.idekey = vscode</code></pre>

<p><code>192.168.86.1</code> è soltanto un esempio dell’IP dell’host Windows sulla rete VMnet8: sostituiscilo con quello
mostrato da <code>ipconfig</code>. <code>localhost</code> funziona solo se VS Code ascolta nella stessa VM (per esempio
con Remote SSH). Consenti TCP 9003 sul firewall Windows dalla VM. Per attivare il debug usa un trigger, per esempio
<code>?XDEBUG_TRIGGER=1</code>.</p>

<pre><code>sudo systemctl restart php-fpm httpd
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

<p>In alternativa al repository MariaDB, puoi usare i pacchetti della distribuzione. Su Fedora 44 la versione
predefinita è MariaDB 11.8. Non combinare pacchetti <code>mariadb-server</code> della distro e
<code>MariaDB-server</code> upstream.</p>

<pre><code>dnf info mariadb-server
sudo dnf install mariadb-server
sudo systemctl enable --now mariadb
mariadb --version</code></pre>

<h3>MariaDB 12.3 (repository ufficiale, Enterprise Linux 10)</h3>

<p>Per AlmaLinux, Rocky Linux e Oracle Linux 10 crea <code>/etc/yum.repos.d/MariaDB.repo</code> con il contenuto fornito
dal configuratore ufficiale. Non eseguire questo percorso dopo aver installato il database della distro senza prima
pianificare la migrazione e il backup.</p>

<pre><code>[mariadb]
name = MariaDB
baseurl = https://mirror.mva-n.net/mariadb/yum/12.3/rhel/$releasever/$basearch
gpgkey = https://mirror.mva-n.net/mariadb/yum/RPM-GPG-KEY-MariaDB
gpgcheck = 1</code></pre>

<pre><code>sudo dnf makecache --refresh
sudo dnf install MariaDB-server MariaDB-client
sudo systemctl enable --now mariadb
mariadb --version</code></pre>

<h3>MariaDB 12.3 su Fedora 44: istruzioni disponibili per Fedora 43</h3>

<p><strong>Attenzione alla versione:</strong> le istruzioni MariaDB ricevute fanno riferimento a <strong>Fedora
43</strong>, la versione precedente. Le riportiamo qui per chi prepara Fedora 44, senza presentarle come supporto
ufficiale a Fedora 44. La configurazione fornita per Fedora 43 è:</p>

<pre><code>[mariadb]
name = MariaDB
baseurl = https://mirror.mva-n.net/mariadb/yum/12.3/fedora43-amd64/$releasever/$basearch
gpgkey = https://mirror.mva-n.net/mariadb/yum/RPM-GPG-KEY-MariaDB
gpgcheck = 1</code></pre>

<p>Su Fedora 44 <code>$releasever</code> diventa <code>44</code>: copiare questo blocco non lo trasforma in un
repository Fedora 44 e può produrre un errore di metadati. Il percorso <code>fedora43-amd64</code> è quello riportato
nelle istruzioni ricevute; l’indice upstream consultato espone anche <code>fedora/43/x86_64/</code>. Per un’eventuale
prova usa esclusivamente il percorso Fedora 43 effettivamente pubblicato dal <a
href="https://mariadb.org/download/?t=repo-config">configuratore MariaDB</a>, verifica l’architettura e le dipendenze e
mantieni il riferimento a 43 limitato a questo repository. Non usare <code>--releasever=43</code> per l’intero sistema e
non disabilitare il controllo GPG.</p>

<p>Il comando di installazione indicato nelle istruzioni Fedora 43 è il seguente, da eseguire solo dopo aver verificato
i metadati e la transazione in una VM di prova:</p>

<pre><code>sudo dnf install MariaDB-server MariaDB-client</code></pre>

<p>La compatibilità dei pacchetti Fedora 43 con Fedora 44 non è verificata. Se il repository non risolve correttamente,
usa il percorso <strong>versione distro</strong> descritto sopra e non forzare l’installazione con <code>--nodeps</code>
o <code>--allowerasing</code>.</p>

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
<h2>phpMyAdmin</h2>

<p>L’autologin seguente rimane un’opzione per il laboratorio locale e richiede un account MariaDB con password; root con
sola autenticazione unix_socket non può essere usato dal processo web. Per un accesso con login interattivo imposta
<code>auth_type = cookie</code> e ometti user/password dal file. Il segreto deve essere casuale e diverso su ogni
installazione.</p>


<p>Scarichiamo l'ultima versione di phpMyAdmin e rendiamo il sito disponibile 
    sotto <code>http://localhost:[PORTA]/pma</code>.</p>

<p>Procediamo con l'installazione</p>

<pre><code># mi spoto nella cartella /var/www/html
cd /var/www/html

# Scaricare l'ultima versione (controlla la versione corrente su phpmyadmin.net)
sudo wget https://www.phpmyadmin.net/downloads/phpMyAdmin-latest-all-languages.tar.gz

# Estrarre
sudo tar -xzf phpMyAdmin-latest-all-languages.tar.gz
sudo mv phpMyAdmin-*-all-languages pma

# pulizia
sudo rm phpMyAdmin-latest-all-languages.tar.gz

# Creare la cartella temporanea
sudo mkdir -p /var/www/html/pma/tmp

# Permessi
sudo chown -R apache:apache /var/www/html/pma
sudo find /var/www/html/pma -type d -exec chmod 775 {} \;
sudo find /var/www/html/pma -type f -exec chmod 664 {} \;</code></pre>

<p>Modifichiamo il file di configurazione di phpmyadmin</p>

<pre><code># Generare una stringa casuale per blowfish_secret (es. con openssl):
openssl rand -hex 16

# Copiare il file di config di esempio
sudo cp /var/www/html/pma/config.sample.inc.php /var/www/html/pma/config.inc.php

sudo nano /var/www/html/pma/config.inc.php

# Impostare nel file:
$cfg['blowfish_secret'] = 'stringa-generata-da-openssl-qui';
$cfg['TempDir'] = '/var/www/html/pma/tmp';

# per eseguire il login automatico (AMBIENTE LOCALE) aggiungere o modificare i seguenti parametri
$cfg['Servers'][$i]['host'] = 'localhost';
$cfg['Servers'][$i]['user'] = 'root';
$cfg['Servers'][$i]['password'] = 'PASSWORD-ROOT-CONFIGURATA-NEL-LABORATORIO';
$cfg['Servers'][$i]['auth_type'] = 'config';
$cfg['Servers'][$i]['AllowNoPassword'] = false;</code></pre>
<h2>WordPress</h2>

<p>Per una configurazione veloce di wordpress seguire questi passaggi. Supponiamo di 
    voler creare il sito web <code>www.miosito.wp</code> avente come cartella root <code>/var/www/www.miosito.wp</code>.
    Inoltre suppongo sia già stato configurato correttamento il puntamento DNS. Per prima cosa 
    scarichiamo wordpress e creiamo la cartella del sito.</p>

<p>Cominciamo a creare il database <code>miositowp</code> e il relativo utente <code>utentesito</code> identificato 
    da una password personale robusta</p>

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

<p>Visitando <a href="https://api.wordpress.org/secret-key/1.1/salt/">questo sito</a> aggiungi queste informazioni 
    casuali sostituendo le costanti presenti</p>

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

<p>Crea ora il file conf per il sito (imposta il numero della porta corretta)</p>

<pre><code>sudo tee /etc/httpd/conf.d/www.miosito.wp.conf &gt; /dev/null &lt;&lt;'EOF'
&lt;VirtualHost *:80&gt;
    ServerName www.miosito.wp
    DocumentRoot /var/www/www.miosito.wp
  
    &lt;Directory /var/www/www.miosito.wp&gt;
        DirectoryIndex index.php index.html
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    &lt;/Directory&gt;
  
    ErrorLog /var/log/httpd/miosito.local_error.log
    CustomLog /var/log/httpd/miosito.local_access.log combined
&lt;/VirtualHost&gt;
EOF</code></pre>

<p>Aggiorna i permessi per la cartella root del sito</p>

<pre><code>sudo chown -R apache:apache /var/www/www.miosito.wp
sudo find /var/www/www.miosito.wp -type d -exec chmod 775 {} \;
sudo find /var/www/www.miosito.wp -type f -exec chmod 664 {} \;</code></pre>

<p>Controlla che non ci siano errori e riavvia apache</p>

<pre><code>sudo apachectl configtest
sudo systemctl restart httpd
sudo systemctl status httpd</code></pre>

<p>Supponiamo di creare ora uno script che gestisce la creazione di istanze wordpress sotto la 
    cartella <code>/var/www/html</code>. In questo specifico caso non ho bisogno di creare un file virtualhost. 
    La porta utilizzata è quella locale di apache ovvero la <code>34580</code>. All'inizio dello script ci 
    sono una serie di variabili da modificare secondo il tuo specifico caso</p>

<pre><code>sudo nano /usr/local/bin/wp-manager.sh</code></pre>

<p>Scarica lo script <a href="../../assets/00004/wp-manager.sh.txt">qui</a>. Per rendere eseguibile lo script</p>

<pre><code>sudo chmod +x /usr/local/bin/wp-manager.sh</code></pre>

<p>Prima dell’uso modifica nello script <code>DISTRO</code> (<code>debian</code> per Ubuntu/Debian, <code>rhel</code>
per Enterprise Linux/Fedora), <code>APACHE_PORT</code>, directory, dominio e credenziali del laboratorio. Lo script
richiede root database con password: non presumere che funzioni con la sola autenticazione socket. La porta dell’URL del
browser è quella esposta sull’host; quella configurata nello script è la porta di Apache nel guest.</p>

<p>Esempi d'uso dello script</p>

<pre><code># creo una nuova istanza con nome cartella "miosito" e nome database "wp_miosito"
wp-manager.sh create miosito

# elenco le istanze disponbili
wp-manager.sh list

# cancello l'istanza con nome cartella "miosito" e nome database "wp_miosito"
wp-manager.sh delete miosito

# mi crea una backup bzip2 dell'instanza specificata
wp-manager.sh backup miosito

# mi fa il restore di una istanza salvata in precedenza
wp-manager.sh restore miosito</code></pre>

<p>Dopo <code>create</code>, apri il browser su <code>http://localhost:34580/miosito</code> per completare 
    l'installazione di WordPress.</p>
<h2>Certificati SSL/TLS per i siti Apache</h2>

<p>Per la verifica HTTP-01 il dominio deve risolvere al server e la porta pubblica 80 deve essere raggiungibile; apri
anche 443 per il sito HTTPS. Una porta locale come 34580 e un dominio solo nel file hosts non bastano.</p>


<p>Usiamo Certbot con Let's Encrypt per i siti raggiungibili da internet. Let's Encrypt 
    fornisce certificati gratuiti e riconosciuti da tutti i browser.</p>

<pre><code># Installare Certbot
sudo dnf install certbot python3-certbot-apache -y

# Ottenere e installare il certificato (modifica automaticamente il virtual host)
sudo certbot --apache -d miosito.com -d www.miosito.com

# Certbot chiederà:
# - indirizzo email per notifiche di scadenza
# - accettazione termini di servizio
# - se redirigere HTTP → HTTPS automaticamente (consigliato: sì)</code></pre>

<p>Controlla la pianificazione del rinnovo con <code>systemctl list-timers --all | grep -i certbot</code> e gli
eventuali job in <code>/etc/cron.d/</code>. Se il pacchetto fornisce <code>certbot-renew.timer</code>, abilitalo con
<code>sudo systemctl enable --now certbot-renew.timer</code>. Puoi testare il rinnovo con:</p>

<pre><code>sudo certbot renew --dry-run</code></pre>

<p>Per Elencare i certificati Let's Encrypt gestiti da Certbot</p>

<pre><code>sudo certbot certificates</code></pre>

<p>Per rimuovere un certificato Let's Encrypt:</p>

<pre><code># Cancellare il certificato (non equivale a revocarlo)
sudo certbot delete --cert-name miosito.com

# In alternativa, solo revocare (mantiene i file)
sudo certbot revoke --cert-path /etc/letsencrypt/live/miosito.com/fullchain.pem

# Dopo la cancellazione, rimuovere il virtual host HTTPS se non più necessario
sudo rm /etc/httpd/conf.d/miosito-ssl.conf
sudo systemctl reload httpd</code></pre>
<h2>Basic Auth Apache</h2>

<p>Crea il file delle password</p>

<pre><code># Crea la directory per i file di auth (fuori dal webroot)
sudo mkdir -p /etc/httpd/auth

# Crea il primo utente (-c crea il file, usalo solo la prima volta)
sudo htpasswd -c /etc/httpd/auth/pma.htpasswd nomeutente

# Per aggiungere altri utenti (senza -c, altrimenti sovrascrive)
sudo htpasswd /etc/httpd/auth/pma.htpasswd altrouser</code></pre>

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
        AuthUserFile /etc/httpd/auth/pma.htpasswd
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

<pre><code>sudo chown root:apache /etc/httpd/auth/pma.htpasswd
sudo chmod 640 /etc/httpd/auth/pma.htpasswd</code></pre>

<p>Verifica la configurazione e riavvia Apache</p>

<pre><code># Controlla che non ci siano errori di sintassi
sudo apachectl configtest

# Riavvia Apache
sudo systemctl restart httpd</code></pre>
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
<li><a href="https://packages.fedoraproject.org/pkgs/php/php/">Fedora: versioni PHP</a></li>
<li><a
href="https://blog.remirepo.net/post/2026/02/24/Install-PHP-8.5-on-Fedora-RHEL-CentOS-Stream-Alma-Rocky-or-other-clone">REMI:
installazione PHP 8.5</a></li>
<li><a href="https://fedoraproject.org/wiki/Changes/Remove_Support_For_SELinux_Runtime_Disable">Fedora: disattivazione
SELinux con parametro kernel</a></li>
<li><a href="https://mirror.mariadb.org/yum/12.3/fedora/43/x86_64/">MariaDB 12.3: indice pacchetti Fedora 43
x86_64</a></li>
<li><a href="https://mariadb.org/download/?t=repo-config">Configuratore repository MariaDB</a></li>
<li><a
href="https://mariadb.com/docs/server/clients-and-utilities/deployment-tools/mariadb-secure-installation">MariaDB:
configurazione iniziale e autenticazione root</a></li>
<li><a href="https://docs.phpmyadmin.net/en/latest/config.html">Configurazione phpMyAdmin</a></li>
<li><a href="https://xdebug.org/docs/step_debug">Xdebug: debug remoto e trigger</a></li>
<li><a href="https://eff-certbot.readthedocs.io/en/stable/using.html">Certbot: uso, rinnovo e cancellazione</a></li>
</ul>
