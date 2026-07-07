package birt.daw.profesoresAPI.servicio;

import java.util.List;
import birt.daw.profesoresAPI.entity.Profesor;

public interface ServicioProfesor {
    public List<Profesor> findAll();
    public Profesor findById(int id);
    public void save(Profesor prof);
    public void deleteById(int id);
}