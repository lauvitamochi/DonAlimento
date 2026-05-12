import http from 'k6/http';
import { sleep } from 'k6';

export const options = {
  vus: 10, // Simulamos 10 personas del INAC entrando a la vez
  duration: '30s', // La prueba durará 30 segundos
};

export default function () {
  // REEMPLAZA EL LINK DE ABAJO POR EL TUYO
  http.get('https://donalimento-23129.web.app/'); 
  sleep(1);
}