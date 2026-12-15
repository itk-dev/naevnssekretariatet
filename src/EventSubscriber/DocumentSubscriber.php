<?php

namespace App\EventSubscriber;

use App\Entity\Document;
use App\Service\DocumentUploader;
use Doctrine\Bundle\DoctrineBundle\EventSubscriber\EventSubscriberInterface;
use Doctrine\ORM\Event\PostRemoveEventArgs;
use Doctrine\ORM\Events;

class DocumentSubscriber implements EventSubscriberInterface
{
    public function __construct(private readonly DocumentUploader $documentUploader)
    {
    }

    /**
     * Remove document file when a document is removed.
     */
    public function postRemove(PostRemoveEventArgs $args): void
    {
        $object = $args->getObject();
        if ($object instanceof Document) {
            $this->documentUploader->deleteDocumentFile($object);
        }
    }

    public function getSubscribedEvents()
    {
        return [
            Events::postRemove,
        ];
    }
}
