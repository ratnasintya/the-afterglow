<?php
class WisataController extends Controller {
    public function detail(): void {
        $w = (new Wisata)->find((int)($_GET['id'] ?? 0));
        if (!$w) { http_response_code(404); $this->view('404'); return; }
        $this->view('detail', compact('w'));
    }
}
