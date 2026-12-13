@echo off
setlocal
pushd "%~dp0.." || exit /b 1
set "CACHE_DIR=%CD%\node_modules\.cache"
call scripts\php.bat scripts\cname.php
if errorlevel 1 (
    popd
    exit /b 1
)
call npx.cmd --yes gh-pages@6.3.0 -d dist --dotfiles -b gh-pages
set "RESULT=%ERRORLEVEL%"
popd
exit /b %RESULT%
