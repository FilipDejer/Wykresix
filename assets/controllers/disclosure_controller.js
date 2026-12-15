import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['content'];

    toggle({ currentTarget }) {
        const content = this.contentTarget;
        content.hidden = !content.hidden;
        currentTarget.setAttribute('aria-expanded', String(!content.hidden));
    }
}
