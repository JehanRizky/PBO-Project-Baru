package com.studyzone.controller;

import com.studyzone.manager.RoomManager;
import com.studyzone.model.DetailedRoom;
import com.studyzone.model.Room;
import java.util.List;
import javax.ws.rs.Consumes;
import javax.ws.rs.DELETE;
import javax.ws.rs.GET;
import javax.ws.rs.POST;
import javax.ws.rs.PUT;
import javax.ws.rs.Path;
import javax.ws.rs.PathParam;
import javax.ws.rs.Produces;
import javax.ws.rs.core.MediaType;
import javax.ws.rs.core.Response;

@Path("/rooms")
public class RoomController {
    private RoomManager manager = RoomManager.getInstance();

    @GET
    @Produces(MediaType.APPLICATION_JSON)
    public List<Room> getRooms() {
        return manager.getAllRooms();
    }

    @GET
    @Path("/detail/{id}")
    @Produces(MediaType.APPLICATION_JSON)
    public Response getRoomDetailWithHistory(@PathParam("id") String id) {
        // 1. Ambil data ruangan
        Room room = manager.getRoomById(id);
        
        // 2. Ambil history
        List<String[]> history = manager.getHistory(id);
        
        // 3. Gabungkan jadi satu paket JSON
        if (room != null) {
            // Kita pakai class buatan sementara (Inner Class) atau Map biar cepat
            // Tapi karena Java murni agak ribet, kita pakai trik:
            // Kita kirim array: [Objek Ruangan, Array History]
            return Response.ok(new Object[]{room, history}).build();
        }
        return Response.status(Response.Status.NOT_FOUND).build();
    }

    // --- ENDPOINT BARU UNTUK ADMIN ---

    @POST
    @Path("/add")
    @Consumes(MediaType.APPLICATION_JSON)
    public Response addRoom(DetailedRoom room) {
        // CCTV: Cetak ke Output NetBeans
        System.out.println("=== Menerima Request Tambah ===");
        System.out.println("Nama: " + room.getName());
        System.out.println("Tipe: " + room.getType());

        if (manager.addRoom(room)) {
            return Response.ok("Berhasil Disimpan").build();
        }
        System.out.println("GAGAL MENYIMPAN KE SQL"); // Cek jika masuk sini
        return Response.serverError().build();
    }

    @PUT
    @Path("/update/{id}")
    @Consumes(MediaType.APPLICATION_JSON)
    public Response updateRoom(@PathParam("id") String id, DetailedRoom room) {
        // CCTV Update
        System.out.println("=== Menerima Request Update ID: " + id + " ===");
        System.out.println("Nama Baru: " + room.getName());

        if (manager.updateRoom(id, room)) {
            return Response.ok("Berhasil Diupdate").build();
        }
        return Response.serverError().build();
    }

    @DELETE
    @Path("/delete/{id}")
    public Response deleteRoom(@PathParam("id") String id) {
        if (manager.deleteRoom(id)) {
            return Response.ok("Berhasil Dihapus").build();
        }
        return Response.serverError().build();
    }
    
    // --- FITUR MAHASISWA ---

    @POST
    @Path("/use/{id}")
    @Consumes(MediaType.APPLICATION_JSON) // Terima JSON berisi nama user
    public Response useRoom(@PathParam("id") String id, DetailedRoom userJson) {
        // Kita pinjam class DetailedRoom cuma buat nampung nama user (field description)
        // Biar ga repot bikin class baru
        String userName = userJson.getDescription(); 
        
        if (manager.useRoom(id, userName)) {
            return Response.ok("Berhasil Digunakan").build();
        }
        return Response.serverError().build();
    }

    @POST
    @Path("/finish/{id}")
    @Consumes(MediaType.APPLICATION_JSON)
    public Response finishRoom(@PathParam("id") String id, DetailedRoom userJson) {
        String userName = userJson.getDescription();
        
        if (manager.finishRoom(id, userName)) {
            return Response.ok("Berhasil Selesai").build();
        }
        return Response.serverError().build();
    }
}