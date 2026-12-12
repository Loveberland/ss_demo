<?php
// Small helper used by the export/report tools: when a report object goes out of
// scope it flushes whatever was buffered in it to disk.
class ReportFile {
	public $path = null;
	public $data = '';

	public function __destruct() {
		if ($this->path !== null) {
			file_put_contents($this->path, $this->data);
		}
	}
}
