
<p>Aprire group policies</p>

<pre><code>gpedit.msc</code></pre>

<p>Navigare dentro</p>

<pre><code>Computer Configuration –> Administrative Templates –> Windows Components –> BitLocker Drive Encryption –> Operating System Drives</code></pre>

<p>e aprire</p>

<pre><code>Require additional authentication at startup</code></pre>

<p>settare le seguenti opzioni come da immagini</p>

<figure class="article-image">
    <a href="../../assets/00002/devblog_Kh61AHv1J1.webp">
        <img src="../../assets/00002/devblog_Kh61AHv1J1.webp" width="1024" height="549" loading="lazy" alt="">
    </a>
</figure> 
<figure class="article-image">
    <a href="../../assets/00002/devblog_1ndRcwkHpT.webp">
        <img src="../../assets/00002/devblog_1ndRcwkHpT.webp" width="686" height="636" loading="lazy" alt="">
    </a>
</figure> 

<p>By default, only numbers can be used as a PIN. If you want to use a real password with 
    letters and other characters, you must activate the option “Allow enhanced PINs for startup”.</p>

<figure class="article-image">
    <a href="../../assets/00002/devblog_pRMIj4fdKB.webp">
        <img src="../../assets/00002/devblog_pRMIj4fdKB.webp" width="715" height="495" loading="lazy" alt="">
    </a>
</figure> 

<p>Aprire un terminale con diritti di admin e lanciare il seguente comando per settare la password</p>

<pre><code>manage-bde -protectors -add c: -TPMAndPIN</code></pre>

<p>per controllare lo status lanciare il seguente comando</p>

<pre><code>manage-bde -status</code></pre>
