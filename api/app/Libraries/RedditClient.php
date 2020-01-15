<?php
namespace App\Libraries;
use GuzzleHttp\Client;

/**
 * Class RedditClient
 * @package api\Libraries
 */
class RedditClient
{
    /**
     * var array
     */
    private $_result;

    /**
     * var GuzzleHttp\Client
     */
    private $_client;

    /**
     * var string Paging control
     */
    private $_after = "";

    private $_before = "";

    private $_maxPages;

    private $_currentPage = 0;

    public function __construct(int $maxPages = 2)
    {
        $this->_maxPages = $maxPages;

        $this->_client = new Client([
            'base_uri' => 'https://www.reddit.com',
            'timeout'  => 30.0,
            'headers' => [
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/79.0.3945.117 Safari/537.36',
            ]
        ]);

        // $this->authenticate();
    }

    private function authenticate()
    {
        $response = $this->_client->request('POST', 'api/v1/access_token', [
            'auth' => ['Gvfed6u0xUjluw', 'yJDpxA_VNqbuANFdHTCHoPjEE2M'],
            'form_params' => [
                'grant_type' => 'password',
                'username' => '',
                'password' => ''
            ]
        ]);
        file_put_contents("token", $response);
    }

    public function getPosts() : array
    {
        $posts = [];

        if ($this->_currentPage >= $this->_maxPages) {
            return $posts;
        }

        if ($this->_after === null)
            return $posts;

        $moreAvailable = $this->fetchNextPage($this->_after);

        ++$this->_currentPage;

        if (! $moreAvailable) {
            return $posts;
        }

        if (array_key_exists('data', $this->_result)
            && array_key_exists('children', $this->_result['data'])
        ) {
            $this->_after = $this->_result['data']['after'];
            return $this->_result['data']['children'];
        } else {
            return $posts;
        }
    }

    private function fetchNextPage(string $after = "") : bool
    {
        echo "\nGetting posts for page {$this->_currentPage} with query {$after}";
        try {
            sleep(1);

            $response = $this->_client->request('GET', '/.json', [
                'query' => ['after' => $after]
            ]);

            if ($response->getReasonPhrase() == 'OK') {
                $body = $response->getBody();

                $this->_result = json_decode($body, true, 20);
                return true;
            } else {
                return false;
            }
        } catch (RequestException $e) {
            echo Psr7\str($e->getRequest());
            if ($e->hasResponse()) {
                echo Psr7\str($e->getResponse());
            }
        }
    }

    /**
     * Rewind - Iterator interface
     */
    public function rewind()
    {
        --$this->_currentPage;
        $this->_after = '';
    }

    public function current()
    {
        $this->getPosts($this->_after);
    }

    public function key()
    {
        return $this->_currentPage;
    }

    public function next() {
        $this->getPosts($this->_after);
        ++$this->_currentPage;
    }

    public function valid() {
        return true;
    }
}
