<?php

namespace Drupal\store_like\Commands;

use Drush\Commands\DrushCommands;
use Drupal\node\Entity\Node;

/**
 * Drush commands for seeding store data.
 */
class SeedStoresCommand extends DrushCommands {

  /**
   * Seeds sample stores with likes.
   *
   * @command store:seed
   * @aliases ss
   * @usage store:seed
   *   Creates sample stores with random likes.
   */
  public function seedStores() {
    $stores = [
      ['name' => 'Tech Galaxy', 'city' => 'Cairo', 'category' => 'Electronics', 'likes' => 156],
      ['name' => 'Fashion Hub', 'city' => 'Alexandria', 'category' => 'Clothing', 'likes' => 243],
      ['name' => 'Fresh Market', 'city' => 'Giza', 'category' => 'Grocery', 'likes' => 89],
      ['name' => 'Book Corner', 'city' => 'Cairo', 'category' => 'Books', 'likes' => 178],
      ['name' => 'Sports Zone', 'city' => 'Mansoura', 'category' => 'Sports', 'likes' => 312],
      ['name' => 'Home Decor Plus', 'city' => 'Alexandria', 'category' => 'Home', 'likes' => 67],
      ['name' => 'Digital World', 'city' => 'Cairo', 'category' => 'Electronics', 'likes' => 445],
      ['name' => 'Gourmet Kitchen', 'city' => 'Giza', 'category' => 'Restaurant', 'likes' => 521],
      ['name' => 'Pet Paradise', 'city' => 'Cairo', 'category' => 'Pets', 'likes' => 198],
      ['name' => 'Auto Parts Pro', 'city' => 'Alexandria', 'category' => 'Automotive', 'likes' => 134],
    ];

    foreach ($stores as $store) {
      $node = Node::create([
        'type' => 'store',
        'title' => $store['name'],
        'body' => [
          'value' => '<p>Welcome to ' . $store['name'] . '! We offer the best products in ' . $store['category'] . ' category. Visit us today!</p>',
          'format' => 'basic_html',
        ],
        'field_city' => $store['city'],
        'field_category' => $store['category'],
        'field_likes' => $store['likes'],
        'status' => 1,
      ]);
      $node->save();
      $this->logger()->success('Created store: ' . $store['name']);
    }

    $this->logger()->success('Successfully seeded 10 stores!');
  }

}
