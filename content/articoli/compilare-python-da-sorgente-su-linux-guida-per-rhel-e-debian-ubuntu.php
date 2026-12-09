
<p>Questa guida mostra come compilare Python da sorgente su distribuzioni Linux basate su 
    RHEL (Oracle Linux, AlmaLinux, Rocky Linux) e su Debian/Ubuntu. Compilare da sorgente 
    permette di scegliere esattamente la versione da installare, in una directory personalizzata, 
    senza interferire con il Python di sistema.</p>

<h2>Installa le dipendenze di compilazione</h2>

<p>Per RHEL (Oracle Linux 10, AlmaLinux 10, Rocky Linux 10) usa questi comandi</p>

<pre><code>sudo dnf groupinstall "Development Tools"
sudo dnf install zlib-devel ncurses-devel gdbm-devel openssl-devel readline-devel libffi-devel sqlite-devel bzip2-devel xz-devel tk-devel uuid-devel libuuid-devel</code></pre>

<p>Per Debian 13 / Ubuntu 26 usa qesti comandi</p>

<pre><code>sudo apt update
sudo apt install build-essential libz-dev libncurses-dev libgdbm-dev libssl-dev libreadline-dev libffi-dev libsqlite3-dev libbz2-dev liblzma-dev tk-dev uuid-dev libgdbm-compat-dev libzstd-dev</code></pre>

<h2>Scarica e compila i sorgenti</h2>

<p>Setta la variabile <code>PYTHON_VERSION</code> per impostare la versione da installare, 
    la variabile <code>PYTHON_INSTALL_DIR</code> per settare la cartella che conterrà python compilato</p>

<pre><code># Imposta la versione e la directory di installazione
export PYTHON_VERSION="3.14.4"
export PYTHON_INSTALL_DIR="$HOME/PROGS/python${PYTHON_VERSION}"

# Prepara le directory
sudo rm -rf "${PYTHON_INSTALL_DIR}" &amp;&amp; mkdir -p "${PYTHON_INSTALL_DIR}"
mkdir -p ~/sources &amp;&amp; cd ~/sources

# Scarica ed estrai i sorgenti
wget https://www.python.org/ftp/python/${PYTHON_VERSION}/Python-${PYTHON_VERSION}.tar.xz
tar -xf Python-${PYTHON_VERSION}.tar.xz
rm Python-${PYTHON_VERSION}.tar.xz
cd Python-${PYTHON_VERSION}

# Configura
./configure --prefix="${PYTHON_INSTALL_DIR}" --enable-optimizations --with-ensurepip=install

# Compila e installa
make -j $(nproc)
make install</code></pre>

<h2>Aggiorna il PATH</h2>

<p>Apri in modifica il file <code>~/.bashrc</code> e aggiungi le seguenti righe, ricordando di impostare 
    correttamente le variabili <code>PYTHON_VERSION</code> e <code>PYTHON_INSTALL_DIR</code></p>

<pre><code>nano ~/.bashrc

export PYTHON_VERSION="3.14.4"
export PYTHON_INSTALL_DIR="$HOME/PROGS/python${PYTHON_VERSION}"
export PATH="${PYTHON_INSTALL_DIR}/bin:$PATH"</code></pre>

<p>Poi ricarica il file:</p>

<pre><code>source ~/.bashrc</code></pre>

<h2>Verifica l'installazione</h2>

<pre><code>$PYTHON_INSTALL_DIR/bin/python3 --version
$PYTHON_INSTALL_DIR/bin/pip3 --version</code></pre>

<h2>Pulizia</h2>

<pre><code>cd $HOME &amp;&amp; rm -rf ~/sources</code></pre>

<h2>Note finali</h2>

<ul>
    <li>Cambia il valore di <code>PYTHON_VERSION</code> per compilare qualsiasi altra versione.</li>
    <li>L'opzione <code>--enable-optimizations</code> attiva le ottimizzazioni PGO (Profile Guided Optimization): 
        allunga i tempi di compilazione ma migliora le prestazioni a runtime.</li>
    <li>L'installazione avviene in una directory utente (<code>$HOME/PROGS/...</code>), senza toccare 
        il Python di sistema.</li>
</ul>
