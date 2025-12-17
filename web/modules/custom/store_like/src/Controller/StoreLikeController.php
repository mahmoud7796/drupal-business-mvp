<?php

namespace Drupal\store_like\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\node\NodeInterface;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class StoreLikeController extends ControllerBase {

  public function like(NodeInterface $node) {
    if ($node->bundle() !== 'store') {
      throw new AccessDeniedHttpException();
    }

    $likes = $node->get('field_likes')->value ?? 0;
    $node->set('field_likes', $likes + 1);
    $node->save();

    return $this->redirect('entity.node.canonical', [
      'node' => $node->id(),
    ]);
  }
}
