@echo off
setlocal EnableExtensions DisableDelayedExpansion
set "php="
if not exist "%~dp0..\gestione.ini" goto badphp
for /f "usebackq tokens=1,* delims==" %%A in ("%~dp0..\gestione.ini") do if /i "%%A"=="PHP_EXE" set "php=%%B"
if not defined php goto badphp
if not exist "%php%" goto badphp
"%php%" %*
exit /b %ERRORLEVEL%

:badphp
echo Controlla PHP_EXE in gestione.ini nella radice del progetto. 1>&2
exit /b 1
