<?php

namespace RA7\Framework\System\Error;

use RA7\Framework\System\Exception\Exception;
use Throwable;
use RA7\Framework\System\Exception\ExceptionMessage;
use RA7\Framework\System\Exception\ExceptionDetails;
use RA7\Framework\System\Enums\InitiatorsEnum;
use RA7\Framework\System\Exception\ExceptionTypesEnum;

/**
 * Сповіщення фреймворку про експериментальний функціонал.
 *
 * @author Ruslan_A7 (RA7) <https://ra7.iuid.cc>
 * Код може містити деякі частини, що були створені за допомогою ChatGPT.
 * @license RA7 Open Free License
 * @github <https://github.com/Ruslan-A7>
 */

class Experimental extends Exception {

    /**
     * Створити сповіщення про експериментальний функціонал.
     *
     * @param string $message опис сповіщення
     * @param int $code код сповіщення
     * @param null|Throwable $previous попередній виняток/помилка/сповіщення (використовується для відстеження ланцюжків винятків)
     */
    public function __construct(string $message, int $code = 0, ?Throwable $previous = null) {
        $this->fullMessage = new ExceptionMessage('Framework Experimental', $message);
        $this->details = new ExceptionDetails(InitiatorsEnum::Framework, ExceptionTypesEnum::Experimental);

        parent::__construct($this->fullMessage, $this->details, $code, $previous);
    }

}