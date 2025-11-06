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

2. Добавете следния ред (заменете `/path-to-your-project` с пътя до вашия проект):
```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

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

## Важни бележки:

1. Уверете се, че PHP е достъпен от командния ред
2. Уверете се, че имате правилни права за изпълнение
3. Проверете логовете в `storage/logs/laravel.log` за грешки
4. На production сървърите, уверете се че cron job-ът работи правилно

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

