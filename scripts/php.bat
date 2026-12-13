@echo off
setlocal
if not defined DEVBLOG_WAMP_ROOT set "DEVBLOG_WAMP_ROOT=D:\wamp_1.0.0"
if not exist "%DEVBLOG_WAMP_ROOT%\apps\php-current.bat" (
    echo Configura DEVBLOG_WAMP_ROOT in scripts\php.bat 1>&2
    exit /b 1
)
call "%DEVBLOG_WAMP_ROOT%\apps\php-current.bat" %*
exit /b %ERRORLEVEL%
