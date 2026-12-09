<?php

namespace Recurly;

class Pager implements \Iterator
{
    private $_client;
    private $_path;
    private $_options;
    private $_current_page;
    private $_position = 0;

    /**
     * Constructor
     * 
     * @param \Recurly\BaseClient $client  A \Recurly\BaseClient that can make API
     *                                     requests 
     * @param string              $path    Tokenized path to request
     * @param array               $options Additional request parameters (including query parameters)
     */
    public function __construct(\Recurly\BaseClient $client, string $path, array $options = [])
    {
        $this->_client = $client;
        $this->_path = $path;
        $this->_options = $options;
    }

    /**
     * Makes a HEAD request to the API to determine how many total records exist.
     * 
     * @return string
     */
    public function getCount()
    {
        $response = $this->_client->pagerCount($this->_path, $this->_options);
        return $response->getRecordCount();
    }

    /**
     * Performs a request with the pager `limit` set to 1.
     * 
     * @return ?\Recurly\RecurlyResource 
     */
    public function getFirst(): ?\Recurly\RecurlyResource
    {
        $options = array_replace_recursive($this->_options, [ 'params' => [ 'limit' => 1 ] ]);
        $page = $this->_client->nextPage($this->_path, $options);
        if ($page->valid()) {
            return $page->current();
        }
        return null;
    }

    /**
     * Performs a request with the pager `limit` set to `n` and only returns the
     * first `n` results in the response. 
     * 
     * @return array
     */
    public function take(int $n): ?array
    {
        $options = array_replace_recursive($this->_options, [ 'params' => [ 'limit' => $n ] ]);
        $page = $this->_client->nextPage($this->_path, $options);
        if ($page->valid()) {
            return $page->getData();
        }
        return null;
    }

    /**
     * Getter for the Recurly HTTP Response of the current Page
     * 
     * @return \Recurly\Response The Recurly HTTP Response
     */
    public function getResponse(): \Recurly\Response
    {
        return $this->_current_page->getResponse();
    }

    /**
     * Implementation of the Iterator interfaces `rewind` method.
     * Resets the Iterator to the first page of results.
     * 
     * @return void
     */
    public function rewind(): void
    {
        $this->_position = 0;
        $this->_current_page = $this->_client->nextPage(
            $this->_path,
            $this->_options
        );
    }

    /**
     * Implementation of the Iterator interfaces `current` method.
     * 
     * @return \Recurly\RecurlyResource
     */
    public function current(): \Recurly\RecurlyResource
    {
        return $this->_current_page->current();
    }

    /**
     * Implementation of the Iterator interfaces `key` method.
     * Returns the zero-based position of the current resource across all pages.
     * 
     * @return int
     */
    #[\ReturnTypeWillChange]
    public function key()
    {
        return $this->_position;
    }

    /**
     * Implementation of the Iterator interfaces `next` method.
     * Moves the cursor of the current page forward.
     * 
     * @return void
     */
    public function next(): void
    {
        $this->_current_page->next();
        $this->_position++;
    }

    /**
     * Implementation of the Iterator interfaces `valid` method.
     * 
     * @return bool
     */
    public function valid(): bool
    {
        if (!$this->_current_page->valid() && $this->_current_page->getHasMore()) {
            $this->_loadNextPage();
        }
        return $this->_current_page->valid();
    }

    /**
     * Fetches the next page from the API server.
     * 
     * @return void
     */
    private function _loadNextPage(): void
    {
        $next_page = $this->_current_page->getNext();
        $this->_current_page = $this->_client->nextPage($next_page);
    }
}
