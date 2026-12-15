@echo off
setlocal
pushd "%~dp0" || exit /b 1
chcp 65001 >nul
echo Configurazione: gestione.bat legge il percorso di PHP da gestione.ini nella cartella del progetto.
call scripts\php.bat scripts\gestione.php
set "RESULT=%ERRORLEVEL%"
popd
if not "%RESULT%"=="0" pause
exit /b %RESULT%
