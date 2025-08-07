<?php
namespace TransactionController;
class LockTransaction
{
    public function __construct(
        private string $flag_lock = '_lock.flg',
        private string $part_path = 'tmp',
    ) {

    }

    /**
     * Выставляем флаг блокировки
     * @param string $table_lock
     * @return void
     */
    public function setLockFlag( string $table_lock ): void
    {
        if ($this->hasLockFlag($table_lock)) {
            return;
        } else {
            file_put_contents( $this->fillPathToLockFile( $table_lock ), (new \DateTimeImmutable())->format('Y-m-d H:i:s') );
        }
    }

    /**
     * Полное название файла для блокировки
     * @param string $table_lock
     * @return string
     */
    private function getFullFileName( string $table_lock ): string
    {
        return $table_lock . $this->flag_lock;
    }

    /**
     * Удаляем флаг блокировки
     * @param string $table_lock
     * @return void
     */
    public function removeLockFlag( string $table_lock ): void
    {
        if ( $this->hasLockFlag($table_lock) )
            @unlink( $this->fillPathToLockFile($table_lock) );
    }

    /**
     * Проверка флага блокировки
     * @param string $table_lock
     * @return bool
     */
    public function hasLockFlag( string $table_lock ): bool
    {
        return is_file($this->fillPathToLockFile( $table_lock ));
    }

    private function fillPathToLockFile( string $table_lock ): string
    {
        $path_for_save[] = dirname(__DIR__,3);
//        $path_for_save[] = __DIR__;
        $path_for_save[] = $this->part_path;
        $path_for_save[] = $this->getFullFileName($table_lock);

        $filename = implode(DIRECTORY_SEPARATOR,$path_for_save);
        if (!is_dir(dirname($filename))) {
            mkdir(dirname($filename),0777,true);
        }

        return $filename;
    }

    /**
     * Ожидать освобождения таблицы с проверкой $duration сек и попыток $limit
     * @param string $table_lock Название заблокированной таблицы
     * @param int $duration Промежуток времени между проверками
     * @param int $limit Кол-во проверок
     * @return bool
     */
    public function waitQuery(
        string $table_lock,
        int $duration = 1,
        int $limit = 10
    ): bool {
        while ( $limit > 0) {
            if (!$this->hasLockFlag($table_lock)) return false;
            sleep($duration);
            $limit--;
        }
        return $this->hasLockFlag($table_lock);
    }
}