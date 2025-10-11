<?php

namespace RA7\Framework\System\Error;

use RA7\Framework\System\Exception\Exception;
use Throwable;
use RA7\Framework\System\Exception\ExceptionMessage;
use RA7\Framework\System\Exception\ExceptionDetails;
use RA7\Framework\System\Enums\InitiatorsEnum;
use RA7\Framework\System\Exception\ExceptionTypesEnum;

/**
 * Виняток фреймворку лише для розробника - призначено для винятків не доступних користувачам, а лише розробникам
 * (наприклад, для збереження певної інформації в лог без сповіщення користувачу).
 *
 * @author Ruslan_A7 (RA7) <https://ra7.iuid.cc>
 * Код може містити деякі частини, що були створені за допомогою ChatGPT.
 * @license RA7 Open Free License
 * @github <https://github.com/Ruslan-A7>
 */

class DevOnly extends Exception {

    /**
     * Створити виняток лише для розробника.
     *
     * @param string $message опис винятку
     * @param int $code код винятку
     * @param null|Throwable $previous попередній виняток (використовується для відстеження ланцюжків винятків)
     */
    public function __construct(string $message, int $code = 0, ?Throwable $previous = null) {
        $this->fullMessage = new ExceptionMessage('Framework DevOnly', $message);
        $this->details = new ExceptionDetails(InitiatorsEnum::Framework, ExceptionTypesEnum::DevOnly);

        parent::__construct($this->fullMessage, $this->details, $code, $previous);
    }

}