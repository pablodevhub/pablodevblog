@echo off
setlocal
pushd "%~dp0.." || exit /b 1
call scripts\php.bat scripts\build.php
set "RESULT=%ERRORLEVEL%"
popd
exit /b %RESULT%
