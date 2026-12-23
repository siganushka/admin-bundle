import { Controller } from '@hotwired/stimulus';
import Cookies from 'js-cookie';

export default class extends Controller {
  static values = {
    cookie: String
  }

  connect () {
    this.media = window.matchMedia('(prefers-color-scheme: dark)')
    this.onMediaChange = (event) => {
      document.documentElement.setAttribute('data-bs-theme', event.matches ? 'dark' : 'light')
      // Using browser theme
      Cookies.remove(this.cookieValue)
    }

    this.media.addEventListener('change', this.onMediaChange)

    const theme = Cookies.get(this.cookieValue) ?? (this.media.matches ? 'dark' : 'light')
    document.documentElement.setAttribute('data-bs-theme', theme)
  }

  disconnect () {
    this.media.removeEventListener('change', this.onMediaChange)
  }

  toggle () {
    const current = document.documentElement.getAttribute('data-bs-theme')
    const theme = current === 'dark' ? 'light' : 'dark'

    document.documentElement.setAttribute('data-bs-theme', theme)
    Cookies.set(this.cookieValue, theme, { expires: 365, sameSite: 'lax' })
  }
}
