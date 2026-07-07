package birt.daw.profesoresAPI.entity;

import jakarta.persistence.Column;
import jakarta.persistence.Entity;
import jakarta.persistence.GeneratedValue;
import jakarta.persistence.GenerationType;
import jakarta.persistence.Id;
import jakarta.persistence.Table;
import jakarta.validation.constraints.NotBlank;
import jakarta.validation.constraints.Email;

@Entity
@Table(name="profesores")
public class Profesor {

	@Id
	@GeneratedValue(strategy=GenerationType.IDENTITY)
	@Column(name="id")
	private int id;
	
	@NotBlank(message = "El nombre es obligatorio")
	@Column(name="nombre")
    private String nombre;
	
	@NotBlank(message = "La especialidad es obligatoria")
	@Column(name="especialidad")
    private String especialidad;
	
	@NotBlank(message = "El email es obligatorio")
	@Email(message = "El formato del email no es válido")
	@Column(name="email")
    private String email;
	
	// Constructores.
	public Profesor(int id, String nombre, String especialidad, String email) {
		this.id = id;
		this.nombre = nombre;
		this.especialidad = especialidad;
		this.email = email;
	}
	
	public Profesor() {}

	public int getId() {
		return id;
	}

	public void setId(int id) {
		this.id = id;
	}

	public String getNombre() {
		return nombre;
	}

	public void setNombre(String nombre) {
		this.nombre = nombre;
	}

	public String getEspecialidad() {
		return especialidad;
	}

	public void setEspecialidad(String especialidad) {
		this.especialidad = especialidad;
	}

	public String getEmail() {
		return email;
	}

	public void setEmail(String email) {
		this.email = email;
	}

	
}
