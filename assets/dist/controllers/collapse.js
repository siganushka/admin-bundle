import { Controller } from '@hotwired/stimulus';
import Cookies from 'js-cookie';

export default class extends Controller {
  static values = {
    cookie: String
  }

  toggle () {
    const { cookieValue } = this
    document.body.classList.toggle('collapsed')
      ? Cookies.set(cookieValue, 1, { expires: 365, sameSite: 'lax' })
      : Cookies.remove(cookieValue)
  }
}
