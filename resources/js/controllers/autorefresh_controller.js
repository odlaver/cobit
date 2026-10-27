import { Controller } from '@hotwired/stimulus';
import { refresh } from '../lib/navigate';
import { createPoller } from '../lib/poller';

// Segarkan halaman berkala selagi terlihat
export default class extends Controller {
    static values = { every: { type: Number, default: 5000 } };

    connect() {
        this.poller = createPoller(() => refresh(), { visible: this.everyValue, hidden: this.everyValue * 6 });
        this.poller.start(this.everyValue);
    }

    disconnect() {
        this.poller?.stop();
    }
}
