<?php

namespace Drupal\hello_world\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpFoundation\JsonResponse;

/**
 * Hello World controller.
 */
class HelloWorldController extends ControllerBase {

  /**
   * Display Hello World content.
   */
  public function content() {
    $build = [
      '#markup' => $this->t('<h1>Hello World from Drupal 10.5!</h1>
        <p>Welcome to your custom Drupal module.</p>
        <p>Current time: @time</p>
        <p><a href="/hello/json">View JSON version</a></p>', [
        '@time' => date('Y-m-d H:i:s'),
      ]),
      '#cache' => [
        'max-age' => 0, // Disable caching to show current time
      ],
    ];
    return $build;
  }

  /**
   * Return JSON response.
   */
  public function json() {
    $data = [
      'message' => 'Hello World from Drupal 10.5!',
      'timestamp' => time(),
      'formatted_time' => date('Y-m-d H:i:s'),
      'module' => 'hello_world',
    ];
    return new JsonResponse($data);
  }

}