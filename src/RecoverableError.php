<?php

namespace RA7\Framework\System\Error;

use RA7\Framework\System\Exception\Exception;
use Throwable;
use RA7\Framework\System\Exception\ExceptionMessage;
use RA7\Framework\System\Exception\ExceptionDetails;
use RA7\Framework\System\Enums\InitiatorsEnum;
use RA7\Framework\System\Exception\ExceptionTypesEnum;

/**
 * Критична помилка фреймворку що можна обробити та продовжити його роботу.
 *
 * @author Ruslan_A7 (RA7) <https://ra7.iuid.cc>
 * Код може містити деякі частини, що були створені за допомогою ChatGPT.
 * @license RA7 Open Free License
 * @github <https://github.com/Ruslan-A7>
 */
class RecoverableError extends Exception {

    /**
     * Створити критичну помилку що можна обробити.
     *
     * @param string $message опис помилки
     * @param int $code код помилки
     * @param null|Throwable $previous попередній виняток/помилка (використовується для відстеження ланцюжків винятків)
     */
    public function __construct(string $message, int $code = 0, ?Throwable $previous = null) {
        $this->fullMessage = new ExceptionMessage('Framework Recoverable Error', $message);
        $this->details = new ExceptionDetails(InitiatorsEnum::Framework, ExceptionTypesEnum::RecoverableError);

        parent::__construct($this->fullMessage, $this->details, $code, $previous);
    }

}