@echo off
setlocal

pushd "%~dp0" || exit /b 1
if not exist "dist\.nojekyll" (
    >&2 echo The static export is missing. Run build.bat first.
    popd
    exit /b 1
)

rem Set a cache path because this PHP project has no package.json.
set "CACHE_DIR=%~dp0node_modules\.cache"
call npx.cmd --yes gh-pages -d dist --dotfiles -b gh-pages --cname pablodevblog.pubcloud.net
set "DEVBLOG_DEPLOY_EXIT_CODE=%ERRORLEVEL%"
popd
exit /b %DEVBLOG_DEPLOY_EXIT_CODE%
