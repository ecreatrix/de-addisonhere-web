<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\Component\Mailer;

use Symfony\Component\Mime\Message;
use Symfony\Component\Mime\RawMessage;

/**
 * @author Fabien Potencier <fabien@symfony.com>
 */
class SentMessage
{
    private string $debug = '';

    private Envelope $envelope;

    private string $messageId;

    private RawMessage $original;

    private RawMessage $raw;

    /**
     * @internal
     */
    public function __construct( RawMessage $message, Envelope $envelope )
    {
        $message->ensureValidity();

        $this->original = $message;
        $this->envelope = $envelope;

        if ( $message instanceof Message ) {
            $message = clone $message;
            $headers = $message->getHeaders();
            if (  ! $headers->has( 'dashboard-message-ID' ) ) {
                $headers->addIdHeader( 'dashboard-message-ID', $message->generateMessageId() );
            }
            $this->messageId = $headers->get( 'dashboard-message-ID' )->getId();
            $this->raw       = new RawMessage( $message->toIterable() );
        } else {
            $this->raw = $message;
        }
    }

    public function appendDebug( string $debug ): void
    {
        $this->debug .= $debug;
    }

    public function getDebug(): string
    {
        return $this->debug;
    }

    public function getEnvelope(): Envelope
    {
        return $this->envelope;
    }

    public function getMessage(): RawMessage
    {
        return $this->raw;
    }

    public function getMessageId(): string
    {
        return $this->messageId;
    }

    public function getOriginalMessage(): RawMessage
    {
        return $this->original;
    }

    public function setMessageId( string $id ): void
    {
        $this->messageId = $id;
    }

    public function toIterable(): iterable
    {
        return $this->raw->toIterable();
    }

    public function toString(): string
    {
        return $this->raw->toString();
    }
}
