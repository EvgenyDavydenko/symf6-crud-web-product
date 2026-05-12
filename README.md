## Symfony 6 простое CRUD web приложение

### Процесс создания проекта:

* Поднять контейнеры
```
docker compose up -d --build
```
*  Creating Symfony Applications
```
docker exec -it --user www-data nginx-phpfpm bash
composer create-project symfony/skeleton:"6.4.*" ./
```
*  Add necessary packages for development

```
composer require symfony/orm-pack
composer require symfony/twig-bundle
composer require symfony/form
composer require symfony/validator

composer require --dev symfony/maker-bundle
composer require --dev doctrine/doctrine-fixtures-bundle
composer require --dev symfony/profiler-pack
```
* Utility console commands
```
php bin/console make:controller product
php bin/console make:entity product
php bin/console make:migration
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
php bin/console make:form
```
