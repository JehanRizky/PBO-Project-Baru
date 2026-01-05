package com.studyzone.model;

public class Room {
    private String roomId;
    private String name;
    private String type; // Kolom baru agar sesuai Laravel
    private String location;
    private int capacity;
    private String status;

    // Constructor Kosong (Wajib)
    public Room() {}

    // Constructor Lengkap
    public Room(String roomId, String name, String type, String location, int capacity, String status) {
        this.roomId = roomId;
        this.name = name;
        this.type = type;
        this.location = location;
        this.capacity = capacity;
        this.status = status;
    }

    // GETTER & SETTER (Wajib agar bisa jadi JSON)
    public String getRoomId() { return roomId; }
    public void setRoomId(String roomId) { this.roomId = roomId; }

    public String getName() { return name; }
    public void setName(String name) { this.name = name; }

    public String getType() { return type; }
    public void setType(String type) { this.type = type; }

    public String getLocation() { return location; }
    public void setLocation(String location) { this.location = location; }

    public int getCapacity() { return capacity; }
    public void setCapacity(int capacity) { this.capacity = capacity; }

    public String getStatus() { return status; }
    public void setStatus(String status) { this.status = status; }
}