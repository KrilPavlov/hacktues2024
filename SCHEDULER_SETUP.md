# Настройка на Laravel Scheduler

## Проблем
Scheduled командите в `app/Console/Kernel.php` не се изпълняват автоматично.

## Причина
Laravel scheduler изисква cron job (Linux) или Task Scheduler (Windows), който да изпълнява `php artisan schedule:run` на всяка минута.

## Решение

### За Linux/Unix сървър:

1. Отворете crontab:
```bash
crontab -e
```

2. Добавете следния ред (заменете `/path-to-your-project` с пътя до вашия проект и `/usr/bin/php` с пътя до PHP на вашия сървър):
```bash
* * * * * cd /path-to-your-project && /usr/bin/php artisan schedule:run >> /dev/null 2>&1
```

**ВАЖНО:** Винаги използвайте пълен път до PHP изпълнимия файл! За да намерите пътя до PHP, изпълнете:
```bash
which php
# или
whereis php
```

Често срещани пътища:
- `/usr/bin/php`
- `/usr/local/bin/php`
- `/opt/plesk/php/8.1/bin/php` (за Plesk сървъри)

3. Запазете и излезте. Cron job-ът ще започне да работи веднага.

### За Windows сървър:

1. Отворете Task Scheduler (Планировчик на задачи)
2. Създайте нова задача
3. Настройте:
   - **Trigger**: На всяка минута
   - **Action**: Стартиране на програма
   - **Program/script**: `php` (или пълен път до php.exe)
   - **Add arguments**: `artisan schedule:run`
   - **Start in**: Пътят до вашия проект (напр. `C:\Users\ihossain_weband\Desktop\Weband\max0184-lr`)

### За тестване:

Изпълнете ръчно командата:
```bash
php artisan schedule:run
```

Това ще покаже кои команди трябва да се изпълнят в момента.

### Проверка на scheduled командите:

За да видите всички scheduled команди и кога са планирани:
```bash
php artisan schedule:list
```

## Диагностика на проблеми:

### Грешка: "Command 'php' is not defined"

Тази грешка се появява когато cron job-ът не може да намери PHP изпълнимия файл. Решение:

1. Намерете пълния път до PHP:
```bash
which php
# или
whereis php
```

2. Актуализирайте cron job-а с пълния път:
```bash
* * * * * cd /path-to-your-project && /usr/bin/php artisan schedule:run >> /dev/null 2>&1
```

3. Проверете дали cron job-ът работи:
```bash
# Проверете cron логовете
grep CRON /var/log/syslog
# или
tail -f /var/log/cron
```

4. Тествайте ръчно:
```bash
cd /path-to-your-project
/usr/bin/php artisan schedule:run
```

### Проверка на cron job конфигурацията:

```bash
# Вижте текущите cron jobs
crontab -l

# Редактирайте cron jobs
crontab -e
```

## Важни бележки:

1. Уверете се, че PHP е достъпен от командния ред
2. **ВИНАГИ използвайте пълен път до PHP в cron jobs** (напр. `/usr/bin/php` вместо само `php`)
3. Уверете се, че имате правилни права за изпълнение
4. Проверете логовете в `storage/logs/laravel.log` за грешки
5. На production сървърите, уверете се че cron job-ът работи правилно
6. Cron средата може да няма същия PATH като вашия shell - затова винаги използвайте пълни пътища

## Текущи scheduled команди в проекта:

- `export:facebook` - ежедневно
- `sync:gensoft --all` - на всеки 2 часа
- `generate:sitemap` - ежедневно
- `sync-new-products` - ежедневно
- `generate:sitemap-items-images` - ежедневно в 01:00
- `generate:products-export-xml` - на всеки 4 часа
- `generate:products-export-b2b-xml` - на всеки 4 часа (няколко варианта)
- `queue:work` - на всяка минута
- `orders:check-delivery` - на всеки час
- `sync:emag` - на всеки час
- `ReleaseStaleLockedOrders` job - на всеки 5 минути
- `import:linsonmoto` - ежедневно в 08:00

