@echo off
setlocal

rem Update this path if the portable WAMP installation moves.
set "DEVBLOG_WAMP_ROOT=D:\wamp_1.0.0"
set "DEVBLOG_WAMP_PYTHON=%DEVBLOG_WAMP_ROOT%\pyapp\py_bin_env\Scripts\python.exe"
if not exist "%DEVBLOG_WAMP_PYTHON%" (
    >&2 echo WAMP Python was not found at "%DEVBLOG_WAMP_PYTHON%".
    exit /b 1
)

pushd "%~dp0" || exit /b 1
"%DEVBLOG_WAMP_PYTHON%" "%DEVBLOG_WAMP_ROOT%\pyapp\main.py" run php scripts\build.php
set "DEVBLOG_BUILD_EXIT_CODE=%ERRORLEVEL%"
popd
exit /b %DEVBLOG_BUILD_EXIT_CODE%
