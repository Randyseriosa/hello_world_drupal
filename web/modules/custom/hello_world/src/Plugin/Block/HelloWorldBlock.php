<?php

namespace Drupal\hello_world\Plugin\Block;

use Drupal\Core\Block\BlockBase;

/**
 * Provides a 'Hello World' Block.
 *
 * @Block(
 *   id = "hello_world_block",
 *   admin_label = @Translation("Hello World Block"),
 *   category = @Translation("Custom"),
 * )
 */
class HelloWorldBlock extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function build() {
    return [
      '#markup' => $this->t('<div class="hello-world-block">
        <h3>Hello World Block</h3>
        <p>This is a custom block from our Hello World module!</p>
        <p>Visitor count: @count</p>
      </div>', [
        '@count' => rand(100, 999), // Simulate visitor count
      ]),
      '#cache' => [
        'max-age' => 300, // Cache for 5 minutes
      ],
    ];
  }

}