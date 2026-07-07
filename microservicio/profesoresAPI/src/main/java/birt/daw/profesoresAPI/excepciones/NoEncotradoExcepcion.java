package birt.daw.profesoresAPI.excepciones;
import org.springframework.http.HttpStatus;
import org.springframework.web.bind.annotation.ResponseStatus;


//Para que Spring devouelva un error 404
@ResponseStatus(HttpStatus.NOT_FOUND)
public class NoEncotradoExcepcion extends RuntimeException {
    public NoEncotradoExcepcion(String mensaje) {
        super(mensaje);
    }
}
