<?php

declare(strict_types=1);

namespace App\Utils\Message;

use App\Entity\MindmapShare;
use App\Entity\User;
use App\Entity\UserMindmap;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;

class ShareInviteMessage
{
    private TemplatedEmail $email;

    public function __construct(User $inviter, User $recipient, UserMindmap $mindmap, MindmapShare $share)
    {
        $this->email = new TemplatedEmail()
            ->to($recipient->getEmail())
            ->from('noreply@namesarehard.com')
            ->subject("{$inviter->getUsername()} invited you to collaborate on \"{$mindmap->getName()}\"")
            ->htmlTemplate('emails/invite.html.twig')
            ->context([
                'recipient_name' => $recipient->getUsername(),
                'inviter_name' => $inviter->getUsername(),
                'mindmap_title' => $mindmap->getName(),
                'accept_link' => "http://localhost:5173/dashboard?share={$share->getId()}"
            ]);
    }

    public function getEmail(): TemplatedEmail
    {
        return $this->email;
    }
}
