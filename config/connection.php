<?php
class conn {
	public $host = "127.0.0.1"; //"27.124.10.218";
	public $name = "root"; //"newtesting";
	public $pass = ""; //"abcd1234";
	private $table = "pos2_sys";
	/** @var mysqli|null */
	public $link;

	public function __construct() {
		$this->connect();
	}

	public function connect() {
		$this->link = new mysqli($this->host, $this->name, $this->pass, $this->table);
		if ($this->link->connect_errno) {
			die("Can not connect to server");
		}
		$this->link->set_charset('utf8mb4');
	}

	public function close() {
		if ($this->link instanceof mysqli) {
			$this->link->close();
			$this->link = null;
		}
	}

	public function __destruct() {
		$this->close();
	}

	public function query($query) {
		return $this->link->query($query);
	}

	public function fetchArray($result) {
		return $result ? $result->fetch_array() : false;
	}

	public function numRows($result) {
		return $result ? $result->num_rows : 0;
	}

	public function lastInsertedID() {
		return $this->link->insert_id;
	}

	public function fetchAssoc($result) {
		return $result ? $result->fetch_assoc() : false;
	}

	public function affectedRows() {
		return $this->link->affected_rows;
	}

	public function result($result, $num, $field) {
		if (!$result || !mysqli_data_seek($result, $num)) {
			return false;
		}
		$row = mysqli_fetch_array($result, MYSQLI_BOTH);
		return $row[$field] ?? false;
	}

	public function escape_string($query) {
		return $this->real_escape_string($query);
	}

	public function real_escape_string($query) {
		return $this->link->real_escape_string($query);
	}
}

$db = new conn();
